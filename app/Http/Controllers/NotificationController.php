<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Ambil data notifikasi untuk dropdown
    public function data()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $notifications = $user->notifications()->latest()->limit(10)->get();
        $unread = $user->unreadNotifications()->count();

        return response()->json([
            'unread_count' => $unread,
            'notifications' => $notifications->map(fn ($n) => [
                'id'         => $n->id,
                'title'      => $n->title,
                'message'    => $n->message,
                'link'       => $n->link,
                'is_read'    => (bool) $n->is_read,
                'created_at' => $n->created_at->diffForHumans(),
            ]),
        ]);
    }

    // Tandai 1 notifikasi dibaca
    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    // Tandai semua notifikasi dibaca
        public function markAllAsRead()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $user->notifications()->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}

