<?php
namespace App\Services;

use App\Models\User;
use App\Models\Notification;
use App\Mail\NotificationMail;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function notifyAdmin($title, $message, $data = null)
    {
        $admins = User::role('super_admin')->get();

        foreach ($admins as $admin) {
            // Create in-app notification
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'admin_notification',
                'title' => $title,
                'message' => $message,
                'data' => $data,
            ]);

            // Send email notification
            Mail::to($admin->email)->send(new NotificationMail($title, $message));
        }
    }

    public function notifyUser($userId, $title, $message, $data = null)
    {
        $user = User::find($userId);

        if ($user) {
            // Create in-app notification
            Notification::create([
                'user_id' => $userId,
                'type' => 'user_notification',
                'title' => $title,
                'message' => $message,
                'data' => $data,
            ]);

            // Send email notification
            Mail::to($user->email)->send(new NotificationMail($title, $message));
        }
    }

    public function markAsRead($notificationId, $userId)
    {
        Notification::where('id', $notificationId)
            ->where('user_id', $userId)
            ->update(['is_read' => true]);
    }

    public function markAllAsRead($userId)
    {
        Notification::where('user_id', $userId)
            ->update(['is_read' => true]);
    }
}