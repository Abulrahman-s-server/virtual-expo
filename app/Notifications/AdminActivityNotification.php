<?php

namespace App\Notifications;

use App\Models\ActivityLog;
use Illuminate\Notifications\Notification;

/**
 * Stored in the database only, during the request: admins see it in the bell
 * the next time they load a page. No queue worker or websocket server needed.
 */
class AdminActivityNotification extends Notification
{
    public function __construct(public ActivityLog $log)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'action' => $this->log->action,
            'description' => $this->log->description,
            'url' => $this->log->metadata['url'] ?? null,
            'school_id' => $this->log->school_id,
        ];
    }
}
