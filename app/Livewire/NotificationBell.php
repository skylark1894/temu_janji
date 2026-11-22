<?php

namespace App\Livewire;

use App\Models\AppNotification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationBell extends Component
{
    public $isOpen = false;

    public function toggleDropdown()
    {
        $this->isOpen = !$this->isOpen;
    }

    public function markReadAndNavigate($notificationId)
    {
        $notif = AppNotification::where('user_id', Auth::id())->find($notificationId);
        if ($notif) {
            $notif->markAsRead();
            $this->isOpen = false;
            if ($notif->action_url) {
                return redirect()->to($notif->action_url);
            }
        }
    }

    public function markAllAsRead()
    {
        AppNotification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function render()
    {
        $notifications = Auth::check()
            ? AppNotification::where('user_id', Auth::id())->latest()->take(10)->get()
            : collect();

        $unreadCount = Auth::check()
            ? AppNotification::where('user_id', Auth::id())->unread()->count()
            : 0;

        return view('livewire.notification-bell', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }
}
