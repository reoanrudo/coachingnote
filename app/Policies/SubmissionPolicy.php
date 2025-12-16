<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    protected function isAdmin(User $user): bool
    {
        return $user->role?->name === 'admin';
    }

    public function view(User $user, Submission $submission): bool
    {
        // 管理者、提出者、課題の作成者（コーチ）が閲覧可
        return $this->isAdmin($user)
            || $submission->student_user_id === $user->id
            || $submission->assignment?->creator_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        // 学生と管理者のみ提出可（コーチは不可）
        return $this->isAdmin($user) || $user->role?->name === 'student';
    }

    public function update(User $user, Submission $submission): bool
    {
        // 管理者、提出者（再提出）、課題作成者（採点）
        return $this->isAdmin($user)
            || $submission->student_user_id === $user->id
            || $submission->assignment?->creator_user_id === $user->id;
    }

    public function delete(User $user, Submission $submission): bool
    {
        // 管理者のみ（履歴を残す運用が前提）
        return $this->isAdmin($user);
    }
}
