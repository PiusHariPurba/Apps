<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\Task;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller {

    // ─── Stats ───────────────────────────────────────────────────────────────
    /**
     * GET /api/admin/stats
     * Statistik lengkap dashboard admin.
     */
    public function stats() {
        $totalUsers       = User::count();
        $totalClients     = User::where('role','client')->count();
        $totalFreelancers = User::where('role','freelancer')->count();
        $activeUsers      = User::where('status','active')->count();

        $totalTasks     = Task::count();
        $openTasks      = Task::where('status','open')->count();
        $ongoingTasks   = Task::where('status','in_progress')->count();
        $completedTasks = Task::where('status','completed')->count();

        $totalOffers    = Offer::count();
        $pendingOffers  = Offer::where('status','pending')->count();
        $acceptedOffers = Offer::where('status','accepted')->count();

        $totalRevenue   = Payment::where('status','verified')->sum('amount');
        $pendingPayments = Payment::where('status','pending')->count();

        return response()->json(['success'=>true,'data'=>[
            'users' => [
                'total'       => $totalUsers,
                'clients'     => $totalClients,
                'freelancers' => $totalFreelancers,
                'active'      => $activeUsers,
            ],
            'tasks' => [
                'total'     => $totalTasks,
                'open'      => $openTasks,
                'ongoing'   => $ongoingTasks,
                'completed' => $completedTasks,
            ],
            'offers' => [
                'total'    => $totalOffers,
                'pending'  => $pendingOffers,
                'accepted' => $acceptedOffers,
            ],
            'payments' => [
                'total_revenue'   => $totalRevenue,
                'pending_count'   => $pendingPayments,
            ],
        ]]);
    }

    // ─── Users ────────────────────────────────────────────────────────────────
    public function index(Request $request) {
        $query = User::query();
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($q2) => $q2->where('name','like',"%$q%")
                ->orWhere('email','like',"%$q%")
                ->orWhere('username','like',"%$q%"));
        }
        if ($request->filled('role'))   $query->where('role', $request->role);
        if ($request->filled('status')) $query->where('status', $request->status);

        $users = $query->latest()->paginate($request->integer('per_page', 15));
        return response()->json(['success'=>true,'data'=>$users]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'username' => 'required|string|unique:users,username',
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
            'role'     => 'required|in:client,freelancer',
            'status'   => 'in:active,suspended',
            'is_admin' => 'boolean',
        ]);
        $user = User::create([...$validated, 'password'=>Hash::make($validated['password'])]);
        return response()->json(['success'=>true,'message'=>'User berhasil dibuat.','data'=>$user], 201);
    }

    public function update(Request $request, int $id) {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'name'     => 'sometimes|string|max:255',
            'username' => 'sometimes|string|unique:users,username,'.$id,
            'role'     => 'sometimes|in:client,freelancer',
            'status'   => 'sometimes|in:active,suspended',
            'is_admin' => 'sometimes|boolean',
        ]);
        $user->update($validated);
        return response()->json(['success'=>true,'message'=>'User diperbarui.','data'=>$user]);
    }

    public function destroy(int $id) {
        $user = User::findOrFail($id);
        if ($user->is_admin) {
            return response()->json(['success'=>false,'message'=>'Tidak bisa menghapus akun admin.'], 422);
        }
        $user->delete();
        return response()->json(['success'=>true,'message'=>'User dihapus.']);
    }

    // ─── Tasks (admin) ────────────────────────────────────────────────────────
    /**
     * GET /api/admin/tasks
     */
    public function tasks(Request $request) {
        $query = Task::with('client:id,name,email')->withCount('offers');
        if ($request->filled('status'))   $query->where('status', $request->status);
        if ($request->filled('search'))   $query->where('title','like','%'.$request->search.'%');
        if ($request->filled('category')) $query->where('category', $request->category);

        $tasks = $query->latest()->paginate($request->integer('per_page', 15));
        return response()->json(['success'=>true,'data'=>$tasks]);
    }

    /**
     * PUT /api/admin/tasks/{id}
     * Admin bisa update status atau hapus task apapun.
     */
    public function updateTask(Request $request, int $id) {
        $task = Task::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,completed,cancelled',
        ]);
        $task->update($validated);
        return response()->json(['success'=>true,'message'=>'Status task diperbarui.','data'=>$task]);
    }

    public function destroyTask(int $id) {
        Task::findOrFail($id)->delete();
        return response()->json(['success'=>true,'message'=>'Task dihapus.']);
    }

    // ─── Offers (admin) ───────────────────────────────────────────────────────
    /**
     * GET /api/admin/offers
     */
    public function offers(Request $request) {
        $query = Offer::with([
            'task:id,title,status',
            'freelancer:id,name,email',
        ]);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('task_id')) $query->where('task_id', $request->task_id);

        $offers = $query->latest()->paginate($request->integer('per_page', 15));
        return response()->json(['success'=>true,'data'=>$offers]);
    }

    // ─── Payments (admin verify) ──────────────────────────────────────────────
    /**
     * GET /api/admin/payments
     */
    public function payments(Request $request) {
        $query = Payment::with([
            'task:id,title',
            'client:id,name,email',
            'freelancer:id,name,email',
        ]);
        if ($request->filled('status')) $query->where('status', $request->status);

        $payments = $query->latest()->paginate($request->integer('per_page', 15));
        return response()->json(['success'=>true,'data'=>$payments]);
    }

    /**
     * PUT /api/admin/payments/{id}/verify
     * Admin verifikasi pembayaran + notifikasi ke client & freelancer.
     */
    public function verifyPayment(int $id) {
        $payment = Payment::with(['task.client', 'task.acceptedOffer.freelancer'])
            ->findOrFail($id);

        if ($payment->status !== 'pending') {
            return response()->json(['success'=>false,'message'=>'Pembayaran ini sudah diproses.'], 422);
        }

        $payment->update(['status'=>'verified','verified_at'=>now()]);

        // ── Notifikasi ke client ───────────────────────────────────────
        if ($payment->task?->client_id) {
            Notification::send(
                userId: $payment->task->client_id,
                type:   'payment_verified',
                title:  'Pembayaran Terverifikasi ✅',
                body:   "Pembayaran untuk task \"{$payment->task->title}\" telah diverifikasi oleh admin.",
                data:   ['task_id' => $payment->task_id, 'payment_id' => $payment->id],
            );
        }

        // ── Notifikasi ke freelancer ───────────────────────────────────
        $freelancerId = $payment->task?->acceptedOffer?->freelancer_id;
        if ($freelancerId) {
            Notification::send(
                userId: $freelancerId,
                type:   'payment_verified',
                title:  'Dana Sudah Dicairkan 💰',
                body:   "Pembayaran untuk task \"{$payment->task->title}\" telah diverifikasi. Dana akan segera diterima.",
                data:   ['task_id' => $payment->task_id, 'payment_id' => $payment->id],
            );
        }

        return response()->json(['success'=>true,'message'=>'Pembayaran terverifikasi.','data'=>$payment]);
    }
}
