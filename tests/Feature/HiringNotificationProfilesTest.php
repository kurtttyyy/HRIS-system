<?php

namespace Tests\Feature;

use App\Models\Applicant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HiringNotificationProfilesTest extends TestCase
{
    public function test_internal_document_profiles_are_not_submissions_or_pipeline_entries(): void
    {
        Schema::create('applicants', function ($table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('open_position_id')->nullable();
            $table->string('application_status')->nullable();
            $table->string('email')->nullable();
            $table->string('tracking_number')->nullable();
            $table->softDeletes();
        });
        DB::table('applicants')->insert([
            ['id' => 1, 'user_id' => 1, 'open_position_id' => 1, 'application_status' => 'Hired', 'email' => '', 'tracking_number' => null],
            ['id' => 2, 'user_id' => null, 'open_position_id' => 1, 'application_status' => 'Pending', 'email' => 'applicant@example.com', 'tracking_number' => 'APP-2'],
            ['id' => 3, 'user_id' => 2, 'open_position_id' => 1, 'application_status' => 'Hired', 'email' => 'hired@example.com', 'tracking_number' => 'APP-3'],
            ['id' => 4, 'user_id' => null, 'open_position_id' => 1, 'application_status' => 'Rejected', 'email' => 'rejected@example.com', 'tracking_number' => 'APP-4'],
        ]);

        $this->assertSame([2, 3, 4], Applicant::submittedApplications()->orderBy('id')->pluck('id')->all());
        $this->assertSame([2], Applicant::activeHiringPipeline()->pluck('id')->all());
        $this->assertNotNull(Applicant::find(1));
    }
}
