<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('student_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('grader_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('content_type', 20)->default('video');
            $table->text('content_url')->nullable();
            $table->text('body')->nullable();
            $table->string('status', 20)->default('submitted');
            $table->timestamp('submitted_at')->useCurrent();
            $table->unsignedInteger('version_no')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
