<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Notification;
use App\Models\Offer;
use App\Models\Task;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    /**
     * POST /api/tasks/{id}/offers
     * Freelancer kirim penawaran + notifikasi ke client.
     */
    public function store(Request $request, int $taskId)
    {
        if ($request->user()->role !== 'freelancer') {
            return response()->json(['success' => false, 'message' => 'Hanya freelancer yang bisa mengirim penawaran.'], 403);
        }

        $task = Task::findOrFail($taskId);

        if ($task->status !== 'open') {
            return response()->json(['success' => false, 'message' => 'Task ini sudah tidak menerima penawaran.'], 422);
        }

        $alreadyOffered = Offer::where('task_id', $taskId)
            ->where('freelancer_id', $request->user()->id)
            ->exists();

        if ($alreadyOffered) {
            return response()->json(['success' => false, 'message' => 'Anda sudah mengirim penawaran untuk task ini.'], 422);
        }

        $validated = $request->validate([
            'cover_letter'  => 'required|string|min:20',
            'price'         => 'required|numeric|min:1000',
            'duration_days' => 'required|integer|min:1|max:365',
        ]);

        $offer = Offer::create(array_merge($validated, [
            'task_id'       => $taskId,
            'freelancer_id' => $request->user()->id,
            'status'        => 'pending',
        ]));

        // ── Notifikasi ke client pemilik task ─────────────────────────
        Notification::send(
            userId: $task->client_id,
            type:   'offer_received',
            title:  'Penawaran Baru Masuk',
            body:   "{$request->user()->name} mengajukan penawaran untuk \"{$task->title}\"",
            data:   ['task_id' => $taskId, 'offer_id' => $offer->id],
        );

        return response()->json([
            'success' => true,
            'message' => 'Penawaran berhasil dikirim.',
            'data'    => $offer->load('freelancer:id,name,username,avatar'),
        ], 201);
    }

    /**
     * PUT /api/tasks/{taskId}/offers/{offerId}/accept
     * Client terima penawaran + notifikasi ke freelancer.
     */
    public function accept(Request $request, int $taskId, int $offerId)
    {
        $task = Task::findOrFail($taskId);

        if ($task->client_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $offer = Offer::where('task_id', $taskId)->where('id', $offerId)->firstOrFail();

        if ($offer->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Penawaran ini sudah diproses sebelumnya.'], 422);
        }

        $offer->update(['status' => 'accepted']);
        Offer::where('task_id', $taskId)
            ->where('id', '!=', $offerId)
            ->where('status', 'pending')
            ->update(['status' => 'rejected']);

        $task->update(['status' => 'in_progress']);

        // Buat chat room otomatis jika belum ada
        Chat::firstOrCreate([
            'task_id'       => $taskId,
            'client_id'     => $task->client_id,
            'freelancer_id' => $offer->freelancer_id,
        ]);

        // ── Notifikasi ke freelancer ───────────────────────────────────
        Notification::send(
            userId: $offer->freelancer_id,
            type:   'offer_accepted',
            title:  'Penawaran Diterima! 🎉',
            body:   "Penawaran Anda untuk \"{$task->title}\" telah diterima. Segera mulai pengerjaan.",
            data:   ['task_id' => $taskId, 'offer_id' => $offerId],
        );

        return response()->json([
            'success' => true,
            'message' => 'Penawaran diterima. Task sekarang dalam pengerjaan.',
            'data'    => $offer->load('freelancer:id,name,username,avatar'),
        ]);
    }

    /**
     * PUT /api/tasks/{taskId}/offers/{offerId}/reject
     * Client tolak penawaran.
     */
    public function reject(Request $request, int $taskId, int $offerId)
    {
        $task = Task::findOrFail($taskId);

        if ($task->client_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $offer = Offer::where('task_id', $taskId)->where('id', $offerId)->firstOrFail();

        if ($offer->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Penawaran ini sudah diproses sebelumnya.'], 422);
        }

        $offer->update(['status' => 'rejected']);

        return response()->json([
            'success' => true,
            'message' => 'Penawaran ditolak.',
            'data'    => $offer,
        ]);
    }

    /**
     * GET /api/freelancer/offers
     * Daftar penawaran yang dikirim oleh freelancer yang sedang login.
     * Diurutkan terbaru dahulu, paginated 15/page.
     */
    public function myOffers(Request $request)
    {
        if ($request->user()->role !== 'freelancer') {
            return response()->json(['success' => false, 'message' => 'Hanya freelancer yang bisa mengakses ini.'], 403);
        }

        $offers = Offer::where('freelancer_id', $request->user()->id)
            ->with([
                'task:id,title,category,status,client_id,deadline',
                'task.client:id,name,username,avatar',
            ])
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return response()->json(['success' => true, 'data' => $offers]);
    }

    /**
     * GET /api/tasks/{id}/offers
     */
    public function index(Request $request, int $taskId)
    {
        $task = Task::findOrFail($taskId);

        if ($task->client_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $offers = Offer::where('task_id', $taskId)
            ->with([
                'freelancer:id,name,username,avatar',
                'freelancer.freelancerProfile:user_id,rating,completed_jobs,skills,hourly_rate',
            ])
            ->latest()
            ->get();

        return response()->json(['success' => true, 'data' => $offers]);
    }
}
