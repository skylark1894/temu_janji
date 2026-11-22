<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\User;
use App\Models\Vendor;

class NotificationService
{
    public function notify(?User $user, string $type, string $title, string $message, ?string $actionUrl = null): ?AppNotification
    {
        if (!$user) {
            return null;
        }

        return AppNotification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
        ]);
    }

    public function notifyAdmins(string $type, string $title, string $message, ?string $actionUrl = null): void
    {
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $this->notify($admin, $type, $title, $message, $actionUrl);
        }
    }

    public function notifyVendor(?Vendor $vendor, string $type, string $title, string $message, ?string $actionUrl = null): void
    {
        if (!$vendor || !$vendor->user) {
            return;
        }

        $this->notify($vendor->user, $type, $title, $message, $actionUrl);
    }
}
