<?php

namespace App\Policies;

use App\Models\Annotation;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AnnotationPolicy
{
    protected function isAdmin(User $user): bool
    {
        return $user->role?->name === 'admin';
    }

    public function view(User $user, Annotation $annotation): bool
    {
        if ($this->isAdmin($user)) {
            return true;
        }
        // 動画閲覧権限があるか、もしくは著者自身
        return $annotation->video->owner_user_id === $user->id
            || $annotation->author_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        // コーチと管理者は注釈可能、生徒は後続の動画権限に依存（必要なら拡張）
        return $this->isAdmin($user) || $user->role?->name === 'coach' || $user->role?->name === 'student';
    }

    public function update(User $user, Annotation $annotation): bool
    {
        return $this->isAdmin($user)
            || $annotation->author_user_id === $user->id
            || $annotation->video->owner_user_id === $user->id;
    }

    public function delete(User $user, Annotation $annotation): bool
    {
        return $this->isAdmin($user)
            || $annotation->author_user_id === $user->id
            || $annotation->video->owner_user_id === $user->id;
    }
}
