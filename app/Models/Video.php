<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'owner_user_id',
        'title',
        'description',
        'duration_sec',
        'storage_url',
        'thumbnail_url',
        'visibility',
        'file_size',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'duration_sec' => 'integer',
        'file_size' => 'integer',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function annotations()
    {
        return $this->hasMany(Annotation::class);
    }
}
