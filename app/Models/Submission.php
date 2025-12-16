<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'student_user_id',
        'grader_user_id',
        'content_type',
        'content_url',
        'body',
        'status',
        'submitted_at',
        'version_no',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'version_no' => 'integer',
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function grader()
    {
        return $this->belongsTo(User::class, 'grader_user_id');
    }
}
