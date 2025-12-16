<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Video;
use Illuminate\Auth\Access\Response;

class VideoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    protected function isAdmin(User $user): bool
    {
        return $user->role?->name === 'admin';
    }

    public function view(User $user, Video $video): bool
    {
        if ($this->isAdmin($user)) {
            return true;
        }
        return $video->owner_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        // 全ユーザーに許可（認証済み）
        return true;
    }

    public function update(User $user, Video $video): bool
    {
        return $this->isAdmin($user) || $video->owner_user_id === $user->id;
    }

    public function delete(User $user, Video $video): bool
    {
        return $this->isAdmin($user) || $video->owner_user_id === $user->id;
    }

    public function attachToAssignment(User $user, Video $video): bool
    {
        // 課題に紐づけできるのはオーナーか管理者
        return $this->isAdmin($user) || $video->owner_user_id === $user->id;
    }
}
