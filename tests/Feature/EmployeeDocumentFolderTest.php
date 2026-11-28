<?php

namespace Tests\Feature;

use App\Support\EmployeeDocumentFolder as Folder;
use Tests\TestCase;

class EmployeeDocumentFolderTest extends TestCase
{
    public function test_upload_files_both_semesters_retries_and_unmatched_names(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Schema::create('users', function ($table) {
            $table->id(); $table->string('first_name'); $table->string('middle_name')->nullable();
            $table->string('last_name'); $table->string('role');
            $table->string('account_status')->default('Inactive');
            $table->softDeletes(); $table->timestamps();
        });
        \Illuminate\Support\Facades\Schema::create('applicants', function ($table) {
            $table->id(); $table->unsignedBigInteger('user_id'); $table->string('application_status');
            $table->date('date_hired')->nullable();
            $table->softDeletes(); $table->timestamps();
        });
        \Illuminate\Support\Facades\Schema::create('employees', function ($table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
        });
        \Illuminate\Support\Facades\Schema::create('applicant_documents', function ($table) {
            $table->id(); $table->unsignedBigInteger('applicant_id'); $table->string('filename');
            $table->string('filepath'); $table->string('type'); $table->string('mime_type');
            $table->unsignedBigInteger('size'); $table->softDeletes(); $table->timestamps();
        });
        (require database_path('migrations/2026_11_21_000000_add_parent_folder_to_applicant_documents.php'))->up();
        $user = \App\Models\User::withoutEvents(fn () => \App\Models\User::create([
            'first_name' => 'Juan', 'last_name' => 'Cruz', 'role' => 'Employee', 'account_status' => 'Inactive',
        ]));
        $applicant = \App\Models\Applicant::withoutEvents(fn () => \App\Models\Applicant::create([
            'user_id' => $user->id, 'application_status' => ' hired ',
        ]));
        \App\Models\Applicant::withoutEvents(fn () => \App\Models\Applicant::create([
            'user_id' => $user->id, 'application_status' => 'Rejected',
        ]));
        $upload = function (string $name, string $semester) {
            $request = \Illuminate\Http\Request::create('/folder', 'POST', [
                'paths' => ["Records/2026-2027/$semester/$name/6 TRANSCRIPT OF RECORDS/scan.pdf"],
            ], [], ['documents' => [\Illuminate\Http\UploadedFile::fake()->create('scan.pdf', 1, 'application/pdf')]]);
            return app(\App\Http\Controllers\AdministratorStoreController::class)->store_employee_document_folder($request)->getData(true);
        };
        $firstUpload = $upload('Juan Cruz', '1st Semester');
        $this->assertSame(1, $firstUpload['stored']);
        $this->assertSame([['id' => $user->id, 'stored' => 1, 'existing' => 0]], $firstUpload['employees']);
        $this->assertSame(1, $upload('Cruz, Juan', '2nd Semester')['stored']);
        $repeatUpload = $upload('Juan Cruz', '1st Semester');
        $this->assertSame(1, $repeatUpload['reasons']['duplicate']);
        $this->assertSame([['id' => $user->id, 'stored' => 0, 'existing' => 1]], $repeatUpload['employees']);
        $this->assertSame(1, $upload('Cruz, Juan', '1st Semester')['reasons']['duplicate']);
        $unmatchedUpload = $upload('Unknown Employee', '1st Semester');
        $this->assertSame(1, $unmatchedUpload['skipped']);
        $this->assertSame([], $unmatchedUpload['employees']);
        $this->assertSame('unmatched', $unmatchedUpload['issues'][0]['reason']);
        $this->assertSame(3, \App\Models\ApplicantDocument::count());
        $this->assertSame('Inactive', $user->fresh()->account_status);
        $user->updateQuietly(['first_name' => 'Charmie', 'middle_name' => 'Bueno', 'last_name' => 'Cayago']);
        $this->assertSame(1, $upload('Cayago, Charmie B.- BEC office staff SY 2026-2027', '1st Semester')['reasons']['duplicate']);
        $this->assertSame(1, $upload('Cayago, Charmie X.- BEC office staff SY 2026-2027', '1st Semester')['reasons']['unmatched']);
        $this->assertSame(1, $upload('Cayago, Charmie B.- BEC office staff SY 2026-2027', 'Summer')['reasons']['structure']);
        $this->assertSame(1, \App\Models\ApplicantDocument::where('type', '__FOLDER__')->count());
        $this->actingAs($user);
        $employeeDocuments = app(\App\Http\Controllers\EmployeePageController::class);
        $documentsView = $employeeDocuments->display_document();
        $this->assertCount(2, $documentsView->getData()['allDocuments']);
        $this->assertSame(2, $documentsView->getData()['folders']->sole()['count']);
        foreach (\App\Models\ApplicantDocument::where('type', '!=', '__FOLDER__')->get() as $document) {
            $this->assertSame($applicant->id, $document->applicant_id);
            \Illuminate\Support\Facades\Storage::disk('public')->assertExists($document->filepath);
            $response = $employeeDocuments->view_document($document->id);
            $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
            $this->assertStringStartsWith('inline;', $response->headers->get('Content-Disposition'));
        }
        \App\Models\User::withoutEvents(fn () => \App\Models\User::create([
            'first_name' => 'Charmie', 'middle_name' => 'Bueno', 'last_name' => 'Cayago', 'role' => 'Employee',
        ]));
        $this->assertSame(1, $upload('Cayago, Charmie B.- BEC office staff SY 2026-2027', '2nd Semester')['reasons']['ambiguous']);
        $this->assertSame(3, \App\Models\ApplicantDocument::count());

        $folderController = app(\App\Http\Controllers\EmployeeStoreController::class);
        $importedFolder = \App\Models\ApplicantDocument::where('type', '__FOLDER__')->sole();
        $folderController->create_folder(\Illuminate\Http\Request::create('/folder', 'POST', ['folder_name' => '201 Records']));
        $parentFolder = \App\Models\ApplicantDocument::where('filename', '201 Records')->sole();
        $folderController->move_folder(\Illuminate\Http\Request::create('/folder/move', 'POST', [
            'parent_folder_id' => $parentFolder->id,
        ]), $importedFolder->id);
        $this->assertEquals($parentFolder->id, $importedFolder->fresh()->parent_folder_id);
        $nestedView = $employeeDocuments->display_document()->getData();
        $this->assertSame(2, $nestedView['folders']->firstWhere('id', $importedFolder->id)['count']);
        $this->assertCount(2, $nestedView['allDocuments']);
        $user->setRelation('employee', null);
        view()->share('errors', new \Illuminate\Support\ViewErrorBag());
        $workspace = $employeeDocuments->display_document()->fragment('document-workspace');
        $this->assertStringContainsString('1 subfolder', $workspace);
        $this->assertSame(2, substr_count($workspace, 'data-document-id="'));

        $emptyWorkspace = view('employee.employeeDocument', array_replace($nestedView, [
            'documents' => collect(),
            'selectedFolderKey' => '201-records',
            'activeFolderLabel' => '201 Records',
        ]))->fragment('document-workspace');
        $this->assertStringContainsString('6 TRANSCRIPT OF RECORDS', $emptyWorkspace);
        $this->assertStringContainsString('Back to all folders', $emptyWorkspace);
        $this->assertStringContainsString('Folders in 201 Records', $emptyWorkspace);
        $this->assertStringContainsString('Drop a subfolder here to move it to the top level', $emptyWorkspace);
        $this->assertStringNotContainsString('>All Files</p>', $emptyWorkspace);
        $this->assertStringNotContainsString('>Unfiled</p>', $emptyWorkspace);
        $this->assertStringNotContainsString('data-document-id="', $emptyWorkspace);

        $folderController->create_folder(\Illuminate\Http\Request::create('/folder', 'POST', [
            'folder_name' => 'Supporting Records', 'parent_folder_id' => $importedFolder->id,
        ]));
        $childFolder = \App\Models\ApplicantDocument::where('filename', 'Supporting Records')->sole();
        $this->assertEquals($importedFolder->id, $childFolder->parent_folder_id);

        $folderController->move_folder(\Illuminate\Http\Request::create('/folder/move', 'POST', [
            'parent_folder_id' => $childFolder->id,
        ]), $parentFolder->id);
        $this->assertNull($parentFolder->fresh()->parent_folder_id);
        $this->assertEquals($parentFolder->id, $importedFolder->fresh()->parent_folder_id);

        $tabSession = 'employee-document-folder-test';
        $documentsUrl = route('employee.employeeDocument', ['tab_session' => $tabSession]);
        $this->withSession(['tab_auth_users_employee' => [$tabSession => $user->id]])
            ->from($documentsUrl.'&folder=201-records')
            ->post(route('employee.document.folder.move', ['folderId' => $importedFolder->id]), [
                'parent_folder_id' => '',
                'current_folder' => '201-records',
                'tab_session' => $tabSession,
            ])
            ->assertRedirect($documentsUrl.'&folder=201-records#document-folder-area')
            ->assertSessionHas('success', 'Folder moved successfully.');
        $this->assertNull($importedFolder->fresh()->parent_folder_id);
        $this->get($documentsUrl)->assertOk()->assertSee('6 TRANSCRIPT OF RECORDS');

        $this->postJson(route('employee.document.folder.move', ['folderId' => $importedFolder->id]), [
            'parent_folder_id' => $parentFolder->id,
            'tab_session' => $tabSession,
        ])->assertNoContent();
        $this->assertEquals($parentFolder->id, $importedFolder->fresh()->parent_folder_id);
        $this->get($documentsUrl.'&refresh_workspace=1')
            ->assertOk()
            ->assertSee('1 subfolder')
            ->assertDontSee('data-folder-drag="'.$importedFolder->id.'"', false);

        $this->from($documentsUrl)->post(route('employee.document.folder.rename', ['folderId' => $importedFolder->id]), [
            'folder_name' => 'School Records',
            'tab_session' => $tabSession,
        ])->assertRedirect($documentsUrl.'#document-folder-area');
        $renamedFolder = $importedFolder->fresh();
        $this->assertSame('School Records', $renamedFolder->filename);
        $this->assertSame($importedFolder->filepath, $renamedFolder->filepath);
        $this->get($documentsUrl.'&folder=201-records&refresh_workspace=1')
            ->assertOk()->assertSee('School Records')->assertSee('Actions for School Records');

        $admin = \App\Models\User::withoutEvents(fn () => \App\Models\User::create([
            'first_name' => 'HR', 'last_name' => 'Admin', 'role' => 'Admin',
        ]));
        $file = \App\Models\ApplicantDocument::where('type', '!=', '__FOLDER__')->firstOrFail();
        $oldPath = $file->filepath;
        $adminTab = 'admin-document-move-test';
        $moveUrl = fn ($document) => route('admin.employeeDocuments.move', [
            'employeeId' => $user->id, 'document' => $document->id, 'tab_session' => $adminTab,
        ]);
        $this->actingAs($admin)->withSession(['tab_auth_users_admin' => [$adminTab => $admin->id]]);
        $this->patchJson($moveUrl($file), ['destination_id' => $file->id])->assertUnprocessable();
        $this->patchJson($moveUrl($parentFolder), ['destination_id' => $childFolder->id])->assertUnprocessable();
        $this->patchJson($moveUrl($childFolder), ['destination_id' => null])->assertOk();
        $this->assertNull($childFolder->fresh()->parent_folder_id);
        $this->patchJson($moveUrl($childFolder), ['destination_id' => $importedFolder->id])->assertOk();
        $this->assertEquals($importedFolder->id, $childFolder->fresh()->parent_folder_id);
        $this->patchJson($moveUrl($file), ['destination_id' => $childFolder->id])->assertOk()
            ->assertJsonFragment(['id' => $childFolder->id, 'count' => 1, 'parent_key' => 'required-06']);
        $this->assertStringContainsString('/supporting-records/', $file->fresh()->filepath);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($file->fresh()->filepath)->assertMissing($oldPath);

        $this->actingAs($user);
        $storedFiles = \App\Models\ApplicantDocument::where('type', '!=', '__FOLDER__')->get();
        $this->post(route('employee.document.folder.remove', ['folderKey' => '201-records']), [
            'tab_session' => $tabSession,
        ])->assertRedirect($documentsUrl.'#document-folder-area');
        foreach ([$parentFolder, $renamedFolder, $childFolder, ...$storedFiles] as $removed) {
            $this->assertSoftDeleted($removed);
        }
        foreach ($storedFiles as $file) {
            \Illuminate\Support\Facades\Storage::disk('public')->assertExists($file->filepath);
        }
        $this->get($documentsUrl.'&refresh_workspace=1')->assertOk()->assertDontSee('School Records');
    }

    public function test_uploaded_archive_categories_satisfy_matching_checklist_labels(): void
    {
        $documents = collect([4, 5, 6, 7, 8, 9, 10, 11])
            ->map(fn ($category) => (object) ['type' => Folder::CATEGORIES[$category], 'filename' => 'scan.pdf']);
        $documents->push((object) ['type' => '__FOLDER__', 'filename' => 'Custom Requirement']);
        $required = [
            'Cover Letter', 'Resume/CV', 'Personal Data Sheet (PDS)', 'Transcript Of Records',
            'Diploma', 'PRC License/Board Rating', 'Certificate Of Eligibility / Certificate of Passing',
            'Certifications & Supporting Document', 'Membership/Affiliation', 'Custom Requirement',
        ];

        $this->assertSame(['Custom Requirement'], Folder::missingRequirements($required, Folder::uploadedRequirementKeys($documents))->all());
        $resume = (object) ['type' => 'Resume/CV', 'filename' => 'resume.pdf'];
        $this->assertSame(['Personal Data Sheet'], Folder::missingRequirements(
            ['Resume/CV', 'Personal Data Sheet'],
            Folder::uploadedRequirementKeys([$resume])
        )->all());
    }

    public function test_both_semesters_and_employee_category_orders_are_recognized(): void
    {
        $first = Folder::parse('Records/2026-2027/1st Semester/Dela Cruz, Juan/6 TRANSCRIPT OF RECORDS/scan.pdf');
        $second = Folder::parse('Records/2025-2026/2nd Semester/6 TRANSCRIPT OF RECORDS/Juan Dela Cruz.pdf');
        $this->assertSame('2026-2027', $first['year']);
        $this->assertSame('1st Semester', $first['semester']);
        $this->assertSame('2nd Semester', $second['semester']);
        $this->assertSame(6, $second['category']);
        $this->assertContains('Juan Dela Cruz', $second['candidates']);
        $this->assertSame(Folder::nameKey('Dela Cruz, Juan'), Folder::nameKey('Juan Dela Cruz'));
        $this->assertNotSame(Folder::nameKey('Juan Cruz'), Folder::nameKey('Juan Dela Cruz'));
    }

    public function test_spelling_suggestions_are_for_review_only(): void
    {
        $employees = [
            (object) ['first_name' => 'Louella Jasmin', 'middle_name' => 'Guzman', 'last_name' => 'Lazaro'],
            (object) ['first_name' => 'Stacy Anne', 'middle_name' => 'Candilosas', 'last_name' => 'Saclamitao'],
        ];
        $this->assertSame(['Louella Jasmin Guzman Lazaro'], Folder::suggestedEmployees(['Lazaro, Luella Jasmin G. - BEC office staff'], $employees));
        $this->assertSame(['Stacy Anne Candilosas Saclamitao'], Folder::suggestedEmployees(['Saclamitao, Stacey Anne C.-BEC Office staff'], $employees));
        $this->assertSame([], Folder::suggestedEmployees(['Unknown Employee'], $employees));
    }

    public function test_missing_metadata_and_traversal_are_skipped(): void
    {
        foreach (['Records/Juan/scan.pdf', 'Records/2026-2028/1st Semester/6 TRANSCRIPT OF RECORDS/Juan.pdf',
            'Records/2026-2027/../1st Semester/6 TRANSCRIPT OF RECORDS/Juan.pdf',
            'Records/2026-2027/1st Semester/99 UNKNOWN/Juan.pdf'] as $path) {
            $this->assertNull(Folder::parse($path));
        }
    }

    public function test_all_31_categories_support_windows_safe_punctuation(): void
    {
        foreach (Folder::CATEGORIES as $number => $label) {
            $safe = str_replace('/', '-', $label);
            $meta = Folder::parse("Records/2026-2027/2nd Semester/Juan Cruz/$number $safe/scan.pdf");
            $this->assertSame($number, $meta['category']);
        }
    }
}
