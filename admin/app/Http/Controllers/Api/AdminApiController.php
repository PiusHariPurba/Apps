<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * AdminApiController
 *
 * Exposes a REST API for admin operations.
 * All routes are protected by auth:sanctum + is_admin middleware.
 *
 * Base URL: /api/admin
 */
class AdminApiController extends Controller
{
    // ══════════════════════════════════════════════════════════════════════
    //  DASHBOARD STATS
    // ══════════════════════════════════════════════════════════════════════

    /**
     * GET /api/admin/stats
     * Statistik lengkap untuk dashboard.
     */
    public function stats(): JsonResponse
    {
        $totalRevenue     = Payment::where('status', 'verified')->sum('amount');
        $revenueThisMonth = Payment::where('status', 'verified')
            ->whereMonth('verified_at', now()->month)
            ->whereYear('verified_at', now()->year)
            ->sum('amount');

        return response()->json([
            'success' => true,
            'data'    => [
                'users' => [
                    'total'       => User::count(),
                    'clients'     => User::where('role', 'client')->count(),
                    'freelancers' => User::where('role', 'freelancer')->count(),
                    'active'      => User::where('status', 'active')->count(),
                    'suspended'   => User::where('status', 'suspended')->count(),
                    'admins'      => User::where('is_admin', true)->count(),
                    'new_today'   => User::whereDate('created_at', today())->count(),
                ],
                'tasks' => [
                    'total'       => Task::count(),
                    'open'        => Task::where('status', 'open')->count(),
                    'in_progress' => Task::where('status', 'in_progress')->count(),
                    'completed'   => Task::where('status', 'completed')->count(),
                    'cancelled'   => Task::where('status', 'cancelled')->count(),
                ],
                'offers' => [
                    'total'     => Offer::count(),
                    'pending'   => Offer::where('status', 'pending')->count(),
                    'accepted'  => Offer::where('status', 'accepted')->count(),
                    'rejected'  => Offer::where('status', 'rejected')->count(),
                    'withdrawn' => Offer::where('status', 'withdrawn')->count(),
                ],
                'payments' => [
                    'total_revenue'    => $totalRevenue,
                    'revenue_formatted'=> 'Rp '.number_format($totalRevenue, 0, ',', '.'),
                    'this_month'       => $revenueThisMonth,
                    'pending_count'    => Payment::where('status', 'pending')->count(),
                    'verified_count'   => Payment::where('status', 'verified')->count(),
                ],
                'reviews' => [
                    'total'      => Review::count(),
                    'avg_rating' => round(Review::avg('rating'), 2),
                    'five_stars' => Review::where('rating', 5)->count(),
                ],
            ],
        ]);
    }

    // ══════════════════════════════════════════════════════════════════════
    //  USERS — CRUD
    // ══════════════════════════════════════════════════════════════════════

    /**
     * GET /api/admin/users
     * Daftar pengguna dengan filter & pagination.
     */
    public function indexUsers(Request $request): JsonResponse
    {
        $query = User::withCount(['tasks', 'offers'])
            ->with('freelancerProfile:id,user_id,rating,completed_jobs');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn ($q2) => $q2
                ->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('username', 'like', "%{$q}%")
            );
        }

        if ($request->filled('role'))   $query->where('role', $request->role);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('is_admin')) $query->where('is_admin', $request->boolean('is_admin'));

        $users = $query->latest()->paginate($request->integer('per_page', 15));

        return response()->json(['success' => true, 'data' => $users]);
    }

    /**
     * GET /api/admin/users/{id}
     */
    public function showUser(int $id): JsonResponse
    {
        $user = User::with([
            'freelancerProfile',
            'tasks'  => fn ($q) => $q->latest()->limit(5),
            'offers' => fn ($q) => $q->with('task:id,title')->latest()->limit(5),
        ])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $user]);
    }

    /**
     * POST /api/admin/users
     */
    public function storeUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'username' => 'required|string|unique:users,username|max:255',
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
            'role'     => 'required|in:client,freelancer',
            'status'   => 'sometimes|in:active,suspended',
            'is_admin' => 'sometimes|boolean',
        ]);

        $user = User::create([
            ...$validated,
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengguna berhasil dibuat.',
            'data'    => $user,
        ], 201);
    }

    /**
     * PUT /api/admin/users/{id}
     */
    public function updateUser(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'sometimes|string|max:255',
            'username' => 'sometimes|string|unique:users,username,'.$id.'|max:255',
            'role'     => 'sometimes|in:client,freelancer',
            'status'   => 'sometimes|in:active,suspended',
            'is_admin' => 'sometimes|boolean',
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pengguna berhasil diperbarui.',
            'data'    => $user->fresh(),
        ]);
    }

    /**
     * DELETE /api/admin/users/{id}
     */
    public function destroyUser(int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        if ($user->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus akun admin.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengguna berhasil dihapus.',
        ]);
    }

    /**
     * PUT /api/admin/users/{id}/toggle-status
     * Suspend / aktivasi pengguna.
     */
    public function toggleUserStatus(int $id): JsonResponse
    {
        $user      = User::findOrFail($id);
        $newStatus = $user->status === 'active' ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'message' => "Pengguna sekarang berstatus {$newStatus}.",
            'data'    => ['status' => $newStatus],
        ]);
    }

    /**
     * PUT /api/admin/users/{id}/toggle-admin
     * Grant / revoke hak admin.
     */
    public function toggleAdmin(int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat mengubah hak admin diri sendiri.',
            ], 422);
        }

        $user->update(['is_admin' => ! $user->is_admin]);

        return response()->json([
            'success' => true,
            'message' => $user->is_admin ? 'Hak admin diberikan.' : 'Hak admin dicabut.',
            'data'    => ['is_admin' => $user->is_admin],
        ]);
    }

    // ══════════════════════════════════════════════════════════════════════
    //  TASKS — CRUD
    // ══════════════════════════════════════════════════════════════════════

    /**
     * GET /api/admin/tasks
     */
    public function indexTasks(Request $request): JsonResponse
    {
        $query = Task::with('client:id,name,email,avatar')
            ->withCount('offers');

        if ($request->filled('search'))   $query->where('title', 'like', '%'.$request->search.'%');
        if ($request->filled('status'))   $query->where('status', $request->status);
        if ($request->filled('category')) $query->where('category', $request->category);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);

        $tasks = $query->latest()->paginate($request->integer('per_page', 15));

        return response()->json(['success' => true, 'data' => $tasks]);
    }

    /**
     * GET /api/admin/tasks/{id}
     */
    public function showTask(int $id): JsonResponse
    {
        $task = Task::with([
            'client:id,name,email,avatar',
            'offers.freelancer:id,name,email,avatar',
            'acceptedOffer.freelancer:id,name,email',
            'payment',
            'reviews',
        ])->withCount('offers')->findOrFail($id);

        return response()->json(['success' => true, 'data' => $task]);
    }

    /**
     * POST /api/admin/tasks
     */
    public function storeTask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'client_id'       => 'required|exists:users,id',
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'category'        => 'nullable|string|max:100',
            'budget_min'      => 'nullable|numeric|min:0',
            'budget_max'      => 'nullable|numeric|min:0|gte:budget_min',
            'deadline'        => 'nullable|date|after:today',
            'status'          => 'sometimes|in:open,in_progress,completed,cancelled',
            'required_skills' => 'nullable|array',
        ]);

        $task = Task::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Task berhasil dibuat.',
            'data'    => $task->load('client:id,name,email'),
        ], 201);
    }

    /**
     * PUT /api/admin/tasks/{id}
     */
    public function updateTask(Request $request, int $id): JsonResponse
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'title'           => 'sometimes|string|max:255',
            'description'     => 'sometimes|string',
            'category'        => 'sometimes|nullable|string',
            'budget_min'      => 'sometimes|nullable|numeric|min:0',
            'budget_max'      => 'sometimes|nullable|numeric|min:0',
            'deadline'        => 'sometimes|nullable|date',
            'status'          => 'sometimes|in:open,in_progress,completed,cancelled',
            'required_skills' => 'sometimes|nullable|array',
        ]);

        $task->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Task berhasil diperbarui.',
            'data'    => $task->fresh()->load('client:id,name,email'),
        ]);
    }

    /**
     * DELETE /api/admin/tasks/{id}
     */
    public function destroyTask(int $id): JsonResponse
    {
        Task::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task berhasil dihapus.',
        ]);
    }

    // ══════════════════════════════════════════════════════════════════════
    //  OFFERS
    // ══════════════════════════════════════════════════════════════════════

    /**
     * GET /api/admin/offers
     */
    public function indexOffers(Request $request): JsonResponse
    {
        $query = Offer::with([
            'task:id,title,status,client_id',
            'freelancer:id,name,email,avatar',
        ]);

        if ($request->filled('status'))  $query->where('status', $request->status);
        if ($request->filled('task_id')) $query->where('task_id', $request->task_id);

        $offers = $query->latest()->paginate($request->integer('per_page', 15));

        return response()->json(['success' => true, 'data' => $offers]);
    }

    /**
     * GET /api/admin/offers/{id}
     */
    public function showOffer(int $id): JsonResponse
    {
        $offer = Offer::with([
            'task.client:id,name,email',
            'freelancer:id,name,email,avatar',
            'payment',
            'reviews',
        ])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $offer]);
    }

    // ══════════════════════════════════════════════════════════════════════
    //  PAYMENTS
    // ══════════════════════════════════════════════════════════════════════

    /**
     * GET /api/admin/payments
     */
    public function indexPayments(Request $request): JsonResponse
    {
        $query = Payment::with([
            'task:id,title',
            'client:id,name,email,avatar',
            'freelancer:id,name,email,avatar',
        ]);

        if ($request->filled('status')) $query->where('status', $request->status);

        $payments = $query->latest()->paginate($request->integer('per_page', 15));

        return response()->json(['success' => true, 'data' => $payments]);
    }

    /**
     * PUT /api/admin/payments/{id}/verify
     * Verifikasi pembayaran + kirim notifikasi.
     */
    public function verifyPayment(int $id): JsonResponse
    {
        $payment = Payment::with([
            'task.client',
            'task.acceptedOffer.freelancer',
        ])->findOrFail($id);

        if ($payment->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran ini sudah diproses sebelumnya.',
            ], 422);
        }

        $payment->update([
            'status'      => 'verified',
            'verified_at' => now(),
        ]);

        // Notifikasi → client
        if ($payment->client_id) {
            Notification::send(
                userId: $payment->client_id,
                type:   'payment_verified',
                title:  'Pembayaran Terverifikasi ✅',
                body:   "Pembayaran untuk task \"{$payment->task?->title}\" telah diverifikasi oleh admin.",
                data:   ['task_id' => $payment->task_id, 'payment_id' => $payment->id],
            );
        }

        // Notifikasi → freelancer
        $freelancerId = $payment->task?->acceptedOffer?->freelancer_id ?? $payment->freelancer_id;
        if ($freelancerId) {
            Notification::send(
                userId: $freelancerId,
                type:   'payment_verified',
                title:  'Dana Sudah Dicairkan 💰',
                body:   "Pembayaran untuk task \"{$payment->task?->title}\" telah diverifikasi. Dana akan segera diterima.",
                data:   ['task_id' => $payment->task_id, 'payment_id' => $payment->id],
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil diverifikasi. Notifikasi terkirim.',
            'data'    => $payment->fresh(),
        ]);
    }

    /**
     * PUT /api/admin/payments/{id}/refund
     */
    public function refundPayment(int $id): JsonResponse
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'verified') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pembayaran yang sudah verified yang bisa di-refund.',
            ], 422);
        }

        $payment->update(['status' => 'refunded']);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil di-refund.',
            'data'    => $payment->fresh(),
        ]);
    }

    // ══════════════════════════════════════════════════════════════════════
    //  REVIEWS
    // ══════════════════════════════════════════════════════════════════════

    /**
     * GET /api/admin/reviews
     */
    public function indexReviews(Request $request): JsonResponse
    {
        $query = Review::with([
            'task:id,title',
            'client:id,name,email',
            'freelancer:id,name,email',
        ]);

        if ($request->filled('reviewer_role')) $query->where('reviewer_role', $request->reviewer_role);
        if ($request->filled('rating'))        $query->where('rating', $request->rating);
        if ($request->filled('task_id'))       $query->where('task_id', $request->task_id);

        $reviews = $query->latest()->paginate($request->integer('per_page', 15));

        return response()->json(['success' => true, 'data' => $reviews]);
    }

    /**
     * DELETE /api/admin/reviews/{id}
     * Admin dapat menghapus ulasan yang tidak pantas.
     */
    public function destroyReview(int $id): JsonResponse
    {
        Review::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil dihapus.',
        ]);
    }

    // ══════════════════════════════════════════════════════════════════════
    //  NOTIFICATIONS — Broadcast from Admin
    // ══════════════════════════════════════════════════════════════════════

    /**
     * POST /api/admin/notifications/broadcast
     * Kirim notifikasi ke semua user atau role tertentu.
     */
    public function broadcastNotification(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'body'       => 'required|string|max:500',
            'type'       => 'required|string|max:50',
            'target'     => 'required|in:all,clients,freelancers,user',
            'user_id'    => 'required_if:target,user|exists:users,id',
        ]);

        $query = User::query();

        match ($validated['target']) {
            'clients'     => $query->where('role', 'client'),
            'freelancers' => $query->where('role', 'freelancer'),
            'user'        => $query->where('id', $validated['user_id']),
            default       => $query, // all
        };

        $sent = 0;
        $query->chunk(100, function ($users) use ($validated, &$sent) {
            foreach ($users as $user) {
                Notification::send(
                    userId: $user->id,
                    type:   $validated['type'],
                    title:  $validated['title'],
                    body:   $validated['body'],
                    data:   ['sent_by' => 'admin'],
                );
                $sent++;
            }
        });

        return response()->json([
            'success' => true,
            'message' => "Notifikasi berhasil dikirim ke {$sent} pengguna.",
            'data'    => ['sent_count' => $sent],
        ]);
    }
}
