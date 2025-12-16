<?php

namespace App\Providers;

use App\Models\Annotation;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Video;
use App\Policies\AnnotationPolicy;
use App\Policies\AssignmentPolicy;
use App\Policies\SubmissionPolicy;
use App\Policies\VideoPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Video::class => VideoPolicy::class,
        Annotation::class => AnnotationPolicy::class,
        Assignment::class => AssignmentPolicy::class,
        Submission::class => SubmissionPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
