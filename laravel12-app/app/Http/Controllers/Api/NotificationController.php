<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * GET /api/notifications
     * List notifikasi milik user yang login — paginated 20.
     */
    public function index(Request $request)
    {
        $notifications = Notification::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data'    => $notifications,
        ]);
    }

    /**
     * PUT /api/notifications/{id}/read
     * Tandai satu notifikasi sebagai sudah dibaca.
     */
    public function update(Request $request, int $id)
    {
        $notif = Notification::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if (is_null($notif->read_at)) {
            $notif->update(['read_at' => now()]);
        }

        return response()->json([
            'success' => true,
            'data'    => $notif,
        ]);
    }

    /**
     * POST /api/notifications/read-all
     * Tandai SEMUA notifikasi user yang belum dibaca sebagai sudah dibaca.
     */
    public function readAll(Request $request)
    {
        $count = Notification::where('user_id', $request->user()->id)
            ->unread()
            ->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => "$count notifikasi ditandai sudah dibaca.",
        ]);
    }

    /**
     * GET /api/notifications/unread-count
     * Return jumlah notifikasi yang belum dibaca.
     * Di‑poll setiap 15 detik oleh RealtimeService Flutter.
     */
    public function unreadCount(Request $request)
    {
        $count = Notification::where('user_id', $request->user()->id)
            ->unread()
            ->count();

        return response()->json([
            'success' => true,
            'count'   => $count,
        ]);
    }
}
