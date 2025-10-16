<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Request;

class LogUserActivity
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        if ($event instanceof Login) {
            $this->logLogin($event);
        } elseif ($event instanceof Logout) {
            $this->logLogout($event);
        } elseif ($event instanceof Registered) {
            $this->logRegistered($event);
        }
    }

    private function logLogin(Login $event): void
    {
        ActivityLog::create([
            'user_id' => $event->user->id,
            'activity_type' => 'user_login',
            'description' => "User {$event->user->name} login ke sistem",
            'details' => [
                'user_type' => $event->user->usertype,
                'email' => $event->user->email,
                'login_time' => now()->format('H:i:s'),
            ],
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    private function logLogout($event): void
    {
        if (isset($event->user)) {
            ActivityLog::create([
                'user_id' => $event->user->id,
                'activity_type' => 'user_logout',
                'description' => "User {$event->user->name} logout dari sistem",
                'details' => [
                    'logout_time' => now()->format('H:i:s'),
                ],
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
            ]);
        }
    }

    private function logRegistered(Registered $event): void
    {
        ActivityLog::create([
            'user_id' => $event->user->id,
            'activity_type' => 'user_register',
            'description' => "User baru {$event->user->name} telah mendaftar",
            'details' => [
                'user_type' => $event->user->usertype,
                'email' => $event->user->email,
                'register_time' => now()->format('H:i:s'),
            ],
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'related_user_id' => $event->user->id,
        ]);
    }
}
