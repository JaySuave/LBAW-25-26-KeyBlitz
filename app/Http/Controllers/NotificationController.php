<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderByDesc('date')
            ->paginate(10);

        return view('pages.notifications', compact('notifications'));
    }

    public function markAllRead(): RedirectResponse
    {
        Notification::where('user_id', Auth::id())
            ->where('read', false)
            ->update(['read' => true]);

        return redirect()
            ->route('notifications.index')
            ->with('status', 'All notifications marked as read.');
    }

    public function markRead(string $id): RedirectResponse
    {
        $notification = Notification::where('user_id', Auth::id())
            ->where('notification_id', $id)
            ->firstOrFail();

        $notification->read = true;
        $notification->save();

        return redirect()
            ->route('notifications.index')
            ->with('status', 'Notification marked as read.');
    }

    public function unreadSummary(): JsonResponse
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->where('read', false)
            ->orderByDesc('date')
            ->take(5)
            ->get();

        return response()->json([
            'count' => $notifications->count(),
            'notifications' => $notifications->map(function ($note) {
                return [
                    'id' => $note->notification_id,
                    'message' => $note->message ?? 'Notification',
                    'type' => $note->type,
                    'date_human' => optional($note->date)->diffForHumans(),
                ];
            }),
        ]);
    }
}
