<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;

class AssignmentPolicy
{
    protected function isAdmin(User $user): bool
    {
        return $user->role?->name === 'admin';
    }

    public function view(User $user, Assignment $assignment): bool
    {
        // 作成者/admin/学生（提出予定者）/提出者を許可
        return $this->isAdmin($user)
            || $assignment->creator_user_id === $user->id
            || $user->role?->name === 'student'
            || $assignment->submissions()->where('student_user_id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return $this->isAdmin($user) || $user->role?->name === 'coach';
    }

    public function update(User $user, Assignment $assignment): bool
    {
        return $this->isAdmin($user) || $assignment->creator_user_id === $user->id;
    }

    public function delete(User $user, Assignment $assignment): bool
    {
        return $this->isAdmin($user) || $assignment->creator_user_id === $user->id;
    }
}
