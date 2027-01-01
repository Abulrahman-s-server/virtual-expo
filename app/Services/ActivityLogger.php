<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\School;
use App\Models\User;
use App\Notifications\AdminActivityNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * A note for the admins. The CV or sign-up it describes has already been
     * saved, so a problem here is reported, never shown to the visitor.
     */
    public static function log(string $action, string $description, ?School $school = null, array $metadata = [], ?string $url = null): void
    {
        rescue(fn () => self::write($action, $description, $school, $metadata, $url));
    }

    private static function write(string $action, string $description, ?School $school, array $metadata, ?string $url): void
    {
        if ($url) {
            $metadata['url'] = $url;
        }

        $log = ActivityLog::create([
            'user_id' => Auth::id(),
            'school_id' => $school?->id,
            'action' => $action,
            'description' => $description,
            'metadata' => $metadata,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        $admins = User::where('role', 'admin')->get();

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new AdminActivityNotification($log));
        }
    }
}
