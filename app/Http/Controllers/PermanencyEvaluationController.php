<?php

namespace App\Http\Controllers;

use App\Models\PermanencyEvaluation;
use App\Models\PermanencyEvaluationTemplate;
use App\Models\User;
use App\Support\PermanencyReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PermanencyEvaluationController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user() && in_array(strtolower(trim((string) $request->user()->role)), ['admin', 'administrator'], true)
            && $request->user()->hasAdminPermission('employees'), 403);
    }

    private function authorizeHead(Request $request): User
    {
        $head = $request->user();
        abort_unless($head && strtolower(trim((string) $head->role)) === 'employee'
            && strtolower(trim((string) $head->status)) === 'approved'
            && strtolower(trim((string) $head->department_head)) === 'approved', 403);
        $head->loadMissing(['employee', 'applicant.position']);
        return $head;
    }

    public function customize(Request $request)
    {
        $this->authorizeAdmin($request);
        return view('Admin.permanencyEvaluation', [
            'template' => PermanencyEvaluationTemplate::with('employeeUser.employee')->latest('id')->first(),
            'reviewCount' => PermanencyEvaluation::count(),
        ]);
    }

    public function reviews(Request $request)
    {
        $this->authorizeAdmin($request);
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'recommendation' => ['nullable', Rule::in(['recommend_permanent', 'extend_probation', 'not_recommended'])],
        ]);
        $search = trim($filters['search'] ?? '');
        $recommendation = $filters['recommendation'] ?? '';
        $reviews = PermanencyEvaluation::with(['employeeUser', 'headUser', 'template'])
            ->when($search !== '', function ($query) use ($search) {
                foreach (preg_split('/\s+/', $search) as $word) {
                    $query->whereHas('employeeUser', function ($employee) use ($word) {
                        $employee->where(function ($names) use ($word) {
                            $names->where('first_name', 'like', '%'.$word.'%')
                                ->orWhere('last_name', 'like', '%'.$word.'%')
                                ->orWhere('middle_name', 'like', '%'.$word.'%');
                        });
                    });
                }
            })
            ->when($recommendation !== '', fn ($query) => $query->where('recommendation', $recommendation))
            ->latest()->orderByDesc('id')->paginate(15)->withQueryString();
        return view('Admin.evaluationReviews', compact('reviews', 'search', 'recommendation'));
    }

    public function saveTemplate(Request $request)
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'employee_id' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:150'],
            'instructions' => ['nullable', 'string', 'max:3000'],
            'notice_days' => ['required', 'integer', 'between:0,90'],
            'criteria' => ['required', 'array', 'min:1', 'max:20'],
            'criteria.*.label' => ['required', 'string', 'max:150', 'distinct'],
            'criteria.*.description' => ['nullable', 'string', 'max:500'],
        ]);
        $matches = User::query()
            ->whereRaw("LOWER(TRIM(role)) = 'employee'")
            ->whereRaw("LOWER(TRIM(status)) = 'approved'")
            ->whereHas('employee', fn ($query) => $query->whereRaw('LOWER(TRIM(employee_id)) = ?', [strtolower(trim($data['employee_id']))]))
            ->limit(2)->pluck('id');
        if ($matches->count() !== 1) {
            throw ValidationException::withMessages(['employee_id' => 'Enter an Employee ID that identifies exactly one approved employee.']);
        }
        $data['employee_user_id'] = $matches->first();
        unset($data['employee_id']);
        $data['criteria'] = array_values($data['criteria']);
        $data['created_by'] = $request->user()->id;
        PermanencyEvaluationTemplate::create($data);
        return redirect()->route('admin.employeeEvaluation.customize')->with('success', 'Evaluation form published for the selected employee.');
    }

    public function index(Request $request, PermanencyReview $service)
    {
        $head = $this->authorizeHead($request);
        $template = PermanencyEvaluationTemplate::latest('id')->first();
        $employees = $template?->employee_user_id !== null ? User::with(['employee', 'applicant.position'])
            ->whereKey($template->employee_user_id)
            ->whereRaw("LOWER(TRIM(role)) = 'employee'")
            ->whereRaw("LOWER(TRIM(status)) = 'approved'")->get()
            ->filter(fn ($employee) => $service->eligible($head, $employee, $template->notice_days))->values() : collect();
        if ($employees->isEmpty()) {
            $template = null;
        }
        $reviews = PermanencyEvaluation::with('template')->whereIn('employee_user_id', $employees->pluck('id'))->get();
        return view('employee.permanencyEvaluation', compact('template', 'employees', 'reviews', 'service'));
    }

    public function submit(Request $request, User $employee, PermanencyReview $service)
    {
        $head = $this->authorizeHead($request);
        $employee->loadMissing(['employee', 'applicant.position']);
        return DB::transaction(function () use ($request, $head, $employee, $service) {
            // Serialize submissions for the employee and preserve the published form used.
            User::whereKey($employee->id)->lockForUpdate()->firstOrFail();
            $template = PermanencyEvaluationTemplate::latest('id')->first();
            $teamReview = $request->routeIs('employee.employeeEvaluation.submit');
            abort_unless($template
                && $template->employee_user_id !== null
                && (int) $template->employee_user_id === (int) $employee->id
                && ($teamReview ? $service->canReviewTeamMember($head, $employee) : $service->eligible($head, $employee, $template->notice_days)), 403);
            $due = $teamReview ? now()->toDateString() : $service->dueDate($employee)->toDateString();
            $rules = [
                'template_id' => ['required', Rule::in([$template->id])],
                'ratings' => ['required', 'array', 'size:'.count($template->criteria)],
                'recommendation' => ['required', Rule::in(['recommend_permanent', 'extend_probation', 'not_recommended'])],
                'comments' => ['nullable', 'string', 'max:5000'],
            ];
            foreach ($template->criteria as $index => $criterion) $rules['ratings.'.$index] = ['required', 'integer', 'between:1,5'];
            $data = $request->validate($rules, ['template_id.in' => 'HR updated the form. Refresh this page and use the latest criteria.']);
            if (PermanencyEvaluation::where('employee_user_id', $employee->id)->whereDate('due_date', $due)->exists()) {
                return back()->withErrors(['evaluation' => 'An evaluation has already been submitted for this review date.']);
            }
            PermanencyEvaluation::create([
                'employee_user_id' => $employee->id, 'head_user_id' => $head->id,
                'template_id' => $template->id, 'due_date' => $due,
                'ratings' => array_map(fn ($index) => (int) $data['ratings'][$index], array_keys($template->criteria)),
                'overall_rating' => round(array_sum($data['ratings']) / count($data['ratings']), 2),
                'recommendation' => $data['recommendation'], 'comments' => trim((string) ($data['comments'] ?? '')),
            ]);
            return redirect()->route($teamReview ? 'employee.employeeEvaluation' : 'employee.permanencyEvaluation')->with('success', 'Evaluation submitted to HR for review.');
        });
    }
}
