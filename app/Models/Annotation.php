<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annotation extends Model
{
    protected $fillable = [
        'video_id',
        'author_user_id',
        'parent_comment_id',
        'annotation_type',
        'body',
        'timestamp_sec',
        'snapshot_path',
    ];

    protected $casts = [
        'timestamp_sec' => 'integer',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_user_id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_comment_id');
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'parent_comment_id');
    }
}
