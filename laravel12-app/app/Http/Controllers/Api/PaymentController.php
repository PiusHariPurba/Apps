<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller {
    /**
     * POST /api/tasks/{taskId}/payment
     * Client upload bukti pembayaran ke freelancer.
     */
    public function store(Request $request, int $taskId) {
        $validated = $request->validate([
            'offer_id'       => 'required|exists:offers,id',
            'amount'         => 'required|numeric|min:1000',
            'payment_method' => 'required|string|max:50',
            'proof_image'    => 'nullable|string', // URL dari /api/upload
            'notes'          => 'nullable|string|max:500',
        ]);

        $offer = Offer::where('id', $validated['offer_id'])
            ->where('task_id', $taskId)
            ->where('status', 'accepted')
            ->firstOrFail();

        // Pastikan hanya client pemilik task
        if ($offer->task->client_id !== $request->user()->id) {
            return response()->json(['success'=>false,'message'=>'Forbidden.'], 403);
        }

        $payment = Payment::create([
            'task_id'        => $taskId,
            'offer_id'       => $validated['offer_id'],
            'client_id'      => $request->user()->id,
            'freelancer_id'  => $offer->freelancer_id,
            'amount'         => $validated['amount'],
            'status'         => 'pending',
            'payment_method' => $validated['payment_method'],
            'proof_image'    => $validated['proof_image'] ?? null,
            'notes'          => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran berhasil dikirim. Menunggu konfirmasi admin.',
            'data'    => $payment,
        ], 201);
    }

    /**
     * GET /api/tasks/{taskId}/payment
     * Cek status pembayaran untuk sebuah task.
     */
    public function show(Request $request, int $taskId) {
        $payment = Payment::where('task_id', $taskId)
            ->where(fn($q) => $q->where('client_id', $request->user()->id)
                                ->orWhere('freelancer_id', $request->user()->id))
            ->latest()->first();

        if (!$payment) {
            return response()->json(['success'=>true,'data'=>null,'message'=>'Belum ada pembayaran.']);
        }

        return response()->json(['success'=>true,'data'=>$payment]);
    }

    /**
     * GET /api/payments
     * Riwayat pembayaran milik user (client atau freelancer).
     */
    public function myPayments(Request $request) {
        $userId = $request->user()->id;
        $payments = Payment::where('client_id', $userId)
            ->orWhere('freelancer_id', $userId)
            ->with('task:id,title','offer:id,price')
            ->latest()
            ->paginate(15);

        return response()->json(['success'=>true,'data'=>$payments]);
    }
}
