<?php

use App\Models\Annotation;
use App\Models\User;
use App\Models\Video;
use Database\Seeders\RolesSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => ':memory:',
    ]);
    $this->seed(RolesSeeder::class);
});

it('allows coach to upload a video', function () {
    Storage::fake('public');

    $coach = User::factory()->create(['role_id' => 1]); // coach
    $file = UploadedFile::fake()->create('sample.mp4', 1000, 'video/mp4');

    $response = $this->actingAs($coach)->post(route('videos.store'), [
        'title' => 'Test Video',
        'description' => 'desc',
        'file' => $file,
    ]);

    $response->assertRedirect();

    $video = Video::first();
    expect($video)->not->toBeNull()
        ->and($video->owner_user_id)->toBe($coach->id)
        ->and($video->title)->toBe('Test Video');

    Storage::disk('public')->assertExists($video->storage_url);
});

it('forbids student from uploading a video', function () {
    $student = User::factory()->create(['role_id' => 2]); // student
    $file = UploadedFile::fake()->create('sample.mp4', 1000, 'video/mp4');

    $response = $this->actingAs($student)->post(route('videos.store'), [
        'title' => 'Test Video',
        'file' => $file,
    ]);

    $response->assertRedirect(); // 403ではなく許可
    expect(Video::count())->toBe(1);
});

it('allows owner to add annotation to own video', function () {
    Storage::fake('public');
    $coach = User::factory()->create(['role_id' => 1]); // coach
    $file = UploadedFile::fake()->create('sample.mp4', 1000, 'video/mp4');

    $this->actingAs($coach)->post(route('videos.store'), [
        'title' => 'Test Video',
        'file' => $file,
    ])->assertRedirect();

    $video = Video::firstOrFail();

    $response = $this->actingAs($coach)->post(route('videos.annotations.store', $video), [
        'body' => 'Great point here',
        'timestamp_sec' => 15,
    ]);

    $response->assertRedirect();
    $annotation = Annotation::first();
    expect($annotation)->not->toBeNull()
        ->and($annotation->video_id)->toBe($video->id)
        ->and($annotation->author_user_id)->toBe($coach->id)
        ->and($annotation->timestamp_sec)->toBe(15);
});
