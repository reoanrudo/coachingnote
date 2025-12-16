<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_user_id',
        'related_video_id',
        'title',
        'description',
        'due_at',
        'submission_type',
        'status',
    ];

    protected $casts = [
        'due_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }

    public function relatedVideo()
    {
        return $this->belongsTo(Video::class, 'related_video_id');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
