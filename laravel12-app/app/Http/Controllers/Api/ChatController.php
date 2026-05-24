<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Message;
use App\Models\Notification;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * GET /api/chats
     * Semua chat room milik user yang login.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $chats = Chat::where('client_id', $userId)
            ->orWhere('freelancer_id', $userId)
            ->with([
                'client:id,name,username,avatar',
                'freelancer:id,name,username,avatar',
                'task:id,title,status',
            ])
            ->withCount(['messages as unread_count' => function ($q) use ($userId) {
                $q->whereNull('read_at')->where('sender_id', '!=', $userId);
            }])
            ->with(['messages' => fn($q) => $q->latest()->limit(1)])
            ->orderByDesc('last_message_at')
            ->get();

        return response()->json(['success' => true, 'data' => $chats]);
    }

    /**
     * GET /api/chats/{id}/messages
     *
     * Mode 1 — Normal (pertama kali buka): tanpa after_id
     *   → paginated, newest‑first (seperti semula)
     *
     * Mode 2 — Polling (sudah ada pesan di screen): dengan after_id
     *   → return HANYA pesan baru (id > after_id), oldest‑first, tanpa
     *     pagination — sehingga Flutter tinggal append ke list yang ada.
     */
    public function messages(Request $request, int $chatId)
    {
        $chat   = $this->findAuthorizedChat($request, $chatId);
        $userId = $request->user()->id;

        // Tandai pesan masuk sebagai sudah dibaca (berlaku kedua mode)
        Message::where('chat_id', $chatId)
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $afterId = $request->integer('after_id', 0);

        if ($afterId > 0) {
            // ── MODE POLLING: hanya pesan baru ──────────────────────────
            // Return array biasa (bukan paginated object) supaya Flutter
            // tidak perlu unwrap paginasi.
            $messages = Message::where('chat_id', $chatId)
                ->where('id', '>', $afterId)
                ->with('sender:id,name,username,avatar')
                ->oldest()          // oldest‑first → Flutter tinggal addAll()
                ->get();

            return response()->json([
                'success'  => true,
                'mode'     => 'delta',
                'data'     => $messages,
            ]);
        }

        // ── MODE NORMAL: paginated (pertama kali buka / load more) ──────
        $messages = Message::where('chat_id', $chatId)
            ->with('sender:id,name,username,avatar')
            ->latest()
            ->paginate($request->integer('per_page', 30));

        return response()->json(['success' => true, 'mode' => 'paginated', 'data' => $messages]);
    }

    /**
     * POST /api/chats/{id}/messages
     * Kirim pesan baru + buat notifikasi untuk penerima.
     */
    public function sendMessage(Request $request, int $chatId)
    {
        $chat   = $this->findAuthorizedChat($request, $chatId);
        $sender = $request->user();

        $validated = $request->validate([
            'body'       => 'nullable|string|max:2000|required_without:attachment',
            'attachment' => 'nullable|string',
            'type'       => 'in:text,file,image',
        ]);

        $message = Message::create([
            'chat_id'    => $chatId,
            'sender_id'  => $sender->id,
            'body'       => $validated['body'] ?? null,
            'attachment' => $validated['attachment'] ?? null,
            'type'       => $validated['type'] ?? 'text',
        ]);

        $chat->update(['last_message_at' => now()]);

        // ── Notifikasi ke penerima ────────────────────────────────────
        $recipientId = $chat->client_id === $sender->id
            ? $chat->freelancer_id
            : $chat->client_id;

        $preview = $message->body
            ? (mb_strlen($message->body) > 60
                ? mb_substr($message->body, 0, 60) . '…'
                : $message->body)
            : '📎 File lampiran';

        Notification::send(
            userId: $recipientId,
            type:   'new_message',
            title:  "Pesan dari {$sender->name}",
            body:   $preview,
            data:   ['chat_id' => $chatId],
        );

        return response()->json([
            'success' => true,
            'data'    => $message->load('sender:id,name,username,avatar'),
        ], 201);
    }

    /**
     * POST /api/chats
     * Buat atau dapatkan chat room.
     */
    public function findOrCreate(Request $request)
    {
        $validated = $request->validate([
            'freelancer_id' => 'required|exists:users,id',
            'task_id'       => 'nullable|exists:tasks,id',
        ]);

        $chat = Chat::firstOrCreate([
            'client_id'     => $request->user()->id,
            'freelancer_id' => $validated['freelancer_id'],
            'task_id'       => $validated['task_id'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'data'    => $chat->load([
                'client:id,name,username,avatar',
                'freelancer:id,name,username,avatar',
                'task:id,title,status',
            ]),
        ], $chat->wasRecentlyCreated ? 201 : 200);
    }

    // ─── Helper ──────────────────────────────────────────────────────────────

    private function findAuthorizedChat(Request $request, int $chatId): Chat
    {
        $userId = $request->user()->id;

        return Chat::where('id', $chatId)
            ->where(fn($q) => $q->where('client_id', $userId)->orWhere('freelancer_id', $userId))
            ->firstOrFail();
    }
}
