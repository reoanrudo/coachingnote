<?php

namespace App\Notifications;

use App\Models\Assignment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssignmentReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Assignment $assignment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('課題リマインド: ' . $this->assignment->title)
            ->line('課題: ' . $this->assignment->title)
            ->line('締切: ' . optional($this->assignment->due_at)->format('Y-m-d H:i') ?: '未設定')
            ->action('課題を確認する', url(route('assignments.show', $this->assignment)));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'assignment_id' => $this->assignment->id,
            'title' => $this->assignment->title,
            'due_at' => optional($this->assignment->due_at)->toIso8601String(),
        ];
    }
}
