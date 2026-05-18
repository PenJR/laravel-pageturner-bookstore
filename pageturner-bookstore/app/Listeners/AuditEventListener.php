<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use OwenIt\Auditing\Events\Audited;
use Illuminate\Support\Facades\Notification;
use App\Notifications\CriticalAuditAlert;

class AuditEventListener implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(Audited $event): void
    {
        $audit = $event->audit;

        // Check for critical events
        if ($this->isCriticalEvent($audit)) {
            // Send notification to admins
            Notification::route('mail', config('backup.notifications.mail.to', 'admin@example.com'))
                ->notify(new CriticalAuditAlert($audit));
        }
    }

    private function isCriticalEvent($audit)
    {
        // Critical events: admin actions, role changes, user deletions, etc.
        $criticalEvents = [
            'deleted' => ['App\Models\User'],
            'updated' => ['App\Models\User'], // For role changes
        ];

        if (isset($criticalEvents[$audit->event]) && in_array($audit->auditable_type, $criticalEvents[$audit->event])) {
            // Check if role was changed or user deleted
            if ($audit->event === 'updated' && isset($audit->new_values['role'])) {
                return true;
            }
            if ($audit->event === 'deleted') {
                return true;
            }
        }

        // Admin user actions
        if ($audit->user && $audit->user->isAdmin()) {
            return true;
        }

        return false;
    }
}
