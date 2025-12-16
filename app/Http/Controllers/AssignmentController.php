<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;
use App\Notifications\AssignmentReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function create()
    {
        $this->authorize('create', Assignment::class);
        return view('assignments.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Assignment::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'due_at' => ['nullable', 'date'],
            'submission_type' => ['required', 'string', 'in:video,file,text'],
        ]);

        $assignment = Assignment::create([
            'creator_user_id' => Auth::id(),
            'related_video_id' => null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'due_at' => $data['due_at'] ?? null,
            'submission_type' => $data['submission_type'],
            'status' => 'published',
        ]);

        return redirect()->route('assignments.show', $assignment)->with('status', '課題を作成しました');
    }

    public function show(Assignment $assignment)
    {
        $this->authorize('view', $assignment);

        $submissions = $assignment->submissions()->with('student')->latest()->get();

        return view('assignments.show', [
            'assignment' => $assignment,
            'submissions' => $submissions,
        ]);
    }

    public function submit(Request $request, Assignment $assignment)
    {
        // 提出者（student/admin）か、課題を閲覧できるかを確認
        $this->authorize('view', $assignment);
        $this->authorize('create', Submission::class);

        $data = $request->validate([
            'content_type' => ['required', 'string', 'in:video,file,text'],
            'file' => ['nullable', 'file', 'max:512000', 'required_without:body'], // 約500MB
            'body' => ['nullable', 'string', 'required_without:file'],
        ]);

        $file = $data['file'] ?? null;

        $path = null;
        if ($file) {
            $path = $file->store('submissions', 'public');
        }

        Submission::create([
            'assignment_id' => $assignment->id,
            'student_user_id' => Auth::id(),
            'content_type' => $data['content_type'],
            'content_url' => $path,
            'body' => $data['body'] ?? null,
            'status' => 'submitted',
            'version_no' => 1,
        ]);

        return redirect()->route('assignments.show', $assignment)->with('status', '提出しました');
    }

    public function remind(Request $request, Assignment $assignment)
    {
        $this->authorize('view', $assignment);

        $data = $request->validate([
            'target' => ['required', 'string', 'in:unsubmitted,all'],
        ]);

        $query = User::query()->where('role_id', 2); // student

        if ($data['target'] === 'unsubmitted') {
            $submittedIds = Submission::where('assignment_id', $assignment->id)->pluck('student_user_id');
            $query->whereNotIn('id', $submittedIds);
        }

        $users = $query->get();
        foreach ($users as $user) {
            $user->notify(new AssignmentReminder($assignment));
        }

        return back()->with('status', 'リマインダーを送信しました');
    }
}
