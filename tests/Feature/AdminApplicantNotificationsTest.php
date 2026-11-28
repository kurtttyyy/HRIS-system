<?php

namespace Tests\Feature;

use App\Http\Controllers\AdministratorPageController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminApplicantNotificationsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->softDeletes();
            $table->string('role');
            $table->string('status');
            $table->string('first_name')->nullable();
        });
        Schema::create('open_positions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->softDeletes();
        });
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('open_position_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            foreach (['first_name', 'middle_name', 'last_name', 'name_extension', 'application_status', 'email', 'tracking_number'] as $field) {
                $table->string($field)->nullable();
            }
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function test_submitted_applications_show_names_position_and_submission_date(): void
    {
        DB::table('open_positions')->insert(['id' => 1, 'title' => 'Teacher']);
        DB::table('applicants')->insert([
            ['id' => 1, 'open_position_id' => 1, 'first_name' => 'Ana', 'middle_name' => 'Maria', 'last_name' => 'Santos', 'name_extension' => 'Jr.', 'created_at' => '2026-10-01 09:00:00', 'updated_at' => '2026-10-05 09:00:00', 'deleted_at' => null],
            ['id' => 2, 'open_position_id' => 99, 'first_name' => 'Ben', 'middle_name' => null, 'last_name' => 'Cruz', 'name_extension' => null, 'created_at' => '2026-10-02 09:00:00', 'updated_at' => '2026-10-02 09:00:00', 'deleted_at' => null],
            ['id' => 3, 'open_position_id' => 1, 'first_name' => 'Deleted', 'middle_name' => null, 'last_name' => 'Applicant', 'name_extension' => null, 'created_at' => '2026-10-03 09:00:00', 'updated_at' => '2026-10-03 09:00:00', 'deleted_at' => '2026-10-04 09:00:00'],
            ['id' => 4, 'open_position_id' => null, 'first_name' => 'Imported', 'middle_name' => null, 'last_name' => 'Employee', 'name_extension' => null, 'created_at' => '2026-10-04 09:00:00', 'updated_at' => '2026-10-04 09:00:00', 'deleted_at' => null],
        ]);
        $method = new \ReflectionMethod(AdministratorPageController::class, 'buildAdminNotifications');
        [$items, $stats] = $method->invoke(app(AdministratorPageController::class), [], [], 3, []);
        $submitted = $items->where('badge', 'Submitted')->values();
        $this->assertCount(2, $submitted);
        $this->assertSame('Ben Cruz submitted an application form.', $submitted[0]['message']);
        $this->assertSame('Ana Maria Santos Jr. submitted an application form for Teacher.', $submitted[1]['message']);
        $this->assertSame('2026-10-01 09:00:00', $submitted[1]['date']->format('Y-m-d H:i:s'));
        $this->assertSame('application-submitted-1', $submitted[1]['id']);
        $this->assertSame(3, $stats['hiring']);
    }

    public function test_regularization_review_notification_opens_on_the_seventh_day_before_the_due_date(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('employee_id');
            $table->string('classification');
            $table->string('job_type');
            $table->date('employement_date');
        });
        DB::table('users')->insert(['id' => 1, 'role' => 'Employee', 'status' => 'Approved', 'first_name' => 'Ana']);
        DB::table('employees')->insert([
            'user_id' => 1, 'employee_id' => '00123', 'classification' => 'Probationary',
            'job_type' => 'Non-Teaching', 'employement_date' => '2026-04-10',
        ]);
        $method = new \ReflectionMethod(AdministratorPageController::class, 'buildAdminNotifications');
        $notifications = fn () => $method->invoke(app(AdministratorPageController::class), [], [], 0, []);

        $this->travelTo(now()->setDate(2026, 10, 2)->startOfDay());
        $this->assertSame(0, $notifications()[1]['workforce']);
        $this->travelTo(now()->addDay());
        [$items, $stats] = $notifications();
        $this->assertSame(1, $stats['workforce']);
        $this->assertSame('Regularization review needed', $items->first()['title']);
        $this->assertSame('2026-10-10', $items->first()['date']->toDateString());
        $this->assertSame(route('admin.employeeEvaluation.customize', ['employee_id' => '00123']), $items->first()['href']);
        $this->travelTo(now()->addDays(8));
        $this->assertSame('regularization-review-1-2026-10-10', $notifications()[0]->first()['id']);
        $this->assertSame('Overdue', $notifications()[0]->first()['badge']);
        DB::table('employees')->where('user_id', 1)->update(['classification' => 'Regular']);
        $this->assertSame(0, $notifications()[1]['workforce']);
    }
}
