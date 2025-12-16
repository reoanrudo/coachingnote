<?php

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => ':memory:',
    ]);
    $this->seed(RolesSeeder::class);
});

it('allows coach to create assignment', function () {
    $coach = User::factory()->create(['role_id' => 1]); // coach

    $resp = $this->actingAs($coach)->post(route('assignments.store'), [
        'title' => '課題1',
        'description' => '説明',
        'submission_type' => 'video',
    ]);

    $resp->assertRedirect();
    $a = Assignment::first();
    expect($a)->not->toBeNull()
        ->and($a->creator_user_id)->toBe($coach->id)
        ->and($a->title)->toBe('課題1');
});

it('forbids student from creating assignment', function () {
    $student = User::factory()->create(['role_id' => 2]); // student

    $resp = $this->actingAs($student)->post(route('assignments.store'), [
        'title' => '課題1',
        'submission_type' => 'video',
    ]);

    $resp->assertForbidden();
    expect(Assignment::count())->toBe(0);
});

it('allows student to submit assignment (video)', function () {
    Storage::fake('public');
    $coach = User::factory()->create(['role_id' => 1]);
    $student = User::factory()->create(['role_id' => 2]);
    $other = User::factory()->create(['role_id' => 1]); // コーチだが提出不可

    $this->actingAs($coach)->post(route('assignments.store'), [
        'title' => '課題1',
        'submission_type' => 'video',
    ]);
    $assignment = Assignment::firstOrFail();

    $file = UploadedFile::fake()->create('task.mp4', 1000, 'video/mp4');
    $resp = $this->actingAs($student)->post(route('assignments.submit', $assignment), [
        'content_type' => 'video',
        'file' => $file,
    ]);

    $resp->assertRedirect();
    $sub = Submission::first();
    expect($sub)->not->toBeNull()
        ->and($sub->assignment_id)->toBe($assignment->id)
        ->and($sub->student_user_id)->toBe($student->id)
        ->and($sub->content_type)->toBe('video');

    // コーチは提出できない
    $resp2 = $this->actingAs($other)->post(route('assignments.submit', $assignment), [
        'content_type' => 'video',
        'file' => UploadedFile::fake()->create('task2.mp4', 500, 'video/mp4'),
    ]);
    $resp2->assertForbidden();
});

it('rejects submission without file/body', function () {
    $coach = User::factory()->create(['role_id' => 1]);
    $student = User::factory()->create(['role_id' => 2]);

    $this->actingAs($coach)->post(route('assignments.store'), [
        'title' => '課題1',
        'submission_type' => 'video',
    ]);
    $assignment = Assignment::firstOrFail();

    $resp = $this->actingAs($student)->post(route('assignments.submit', $assignment), [
        'content_type' => 'video',
    ]);

    $resp->assertSessionHasErrors();
    expect(Submission::count())->toBe(0);
});

it('sends reminder to unsubmitted students', function () {
    Notification::fake();
    $coach = User::factory()->create(['role_id' => 1]);
    $student = User::factory()->create(['role_id' => 2]);
    $studentSubmitted = User::factory()->create(['role_id' => 2]);

    // 作成
    $this->actingAs($coach)->post(route('assignments.store'), [
        'title' => '課題1',
        'submission_type' => 'video',
    ]);
    $assignment = Assignment::firstOrFail();

    // 提出済ユーザーを作っておく
    Submission::create([
        'assignment_id' => $assignment->id,
        'student_user_id' => $studentSubmitted->id,
        'content_type' => 'video',
        'status' => 'submitted',
        'version_no' => 1,
    ]);

    // 未提出者にのみ送信
    $resp = $this->actingAs($coach)->post(route('assignments.remind', $assignment), [
        'target' => 'unsubmitted',
    ]);
    $resp->assertRedirect();

    Notification::assertSentTo($student, \App\Notifications\AssignmentReminder::class);
    Notification::assertNotSentTo($studentSubmitted, \App\Notifications\AssignmentReminder::class);
});
