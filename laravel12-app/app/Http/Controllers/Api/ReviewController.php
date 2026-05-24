<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FreelancerProfile;
use App\Models\Notification;
use App\Models\Offer;
use App\Models\Review;
use App\Models\Task;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * POST /api/offers/{offerId}/review
     *
     * Mutual review — client DAN freelancer bisa memberikan review.
     *   - Client:     review tentang kualitas kerja freelancer
     *   - Freelancer: review tentang pengalaman bekerja dengan client
     */
    public function store(Request $request, int $offerId)
    {
        $offer = Offer::with('task')->findOrFail($offerId);
        $user  = $request->user();

        // ── Tentukan peran reviewer ──────────────────────────────────
        $isClient     = ($offer->task->client_id === $user->id);
        $isFreelancer = ($offer->freelancer_id === $user->id);

        if (!$isClient && !$isFreelancer) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak terlibat dalam task ini.',
            ], 403);
        }

        $reviewerRole = $isClient ? 'client' : 'freelancer';

        // ── Validasi: offer harus accepted ───────────────────────────
        if ($offer->status !== 'accepted') {
            return response()->json([
                'success' => false,
                'message' => 'Review hanya bisa diberikan untuk penawaran yang diterima.',
            ], 422);
        }

        // ── Validasi: belum pernah review dari role ini ──────────────
        $alreadyReviewed = Review::where('offer_id', $offerId)
            ->where('reviewer_role', $reviewerRole)
            ->exists();

        if ($alreadyReviewed) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memberikan review untuk penawaran ini.',
            ], 422);
        }

        // ── Validasi input ───────────────────────────────────────────
        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // ── Simpan review ────────────────────────────────────────────
        $review = Review::create([
            'task_id'       => $offer->task_id,
            'offer_id'      => $offerId,
            'client_id'     => $offer->task->client_id,
            'freelancer_id' => $offer->freelancer_id,
            'reviewer_role' => $reviewerRole,
            'rating'        => $validated['rating'],
            'comment'       => $validated['comment'] ?? null,
        ]);

        // ── Update rating profil ─────────────────────────────────────
        if ($isClient) {
            // Client review → update rating freelancer
            $this->updateFreelancerRating($offer->freelancer_id);
        }
        // Note: client rating bisa dikalkulasi dari reviews.reviewer_role = 'freelancer'
        // tapi tidak disimpan di profil terpisah (bisa di-extend nanti)

        // ── Set task completed jika client sudah review ──────────────
        if ($isClient && $offer->task->status !== 'completed') {
            $offer->task->update(['status' => 'completed']);
        }

        // ── Notifikasi ke penerima review ────────────────────────────
        $stars      = str_repeat('⭐', $validated['rating']);
        $recipientId = $isClient ? $offer->freelancer_id : $offer->task->client_id;
        $senderLabel = $isClient ? 'Client' : 'Freelancer';

        Notification::send(
            userId: $recipientId,
            type:   'review_received',
            title:  "Review dari $senderLabel — $stars",
            body:   "{$user->name} memberikan rating {$validated['rating']}/5 untuk \"{$offer->task->title}\"",
            data:   ['task_id' => $offer->task_id, 'offer_id' => $offerId, 'reviewer_role' => $reviewerRole],
        );

        return response()->json([
            'success' => true,
            'message' => 'Review berhasil dikirim. Terima kasih!',
            'data'    => $review->load($isClient ? 'client:id,name,avatar' : 'freelancer:id,name,avatar'),
        ], 201);
    }

    /**
     * GET /api/freelancers/{id}/reviews
     * Review yang diterima oleh freelancer (diberikan oleh client).
     */
    public function index(int $freelancerId)
    {
        $reviews = Review::where('freelancer_id', $freelancerId)
            ->byClient()   // hanya review dari client tentang freelancer ini
            ->with('client:id,name,avatar', 'task:id,title,category')
            ->latest()
            ->paginate(10);

        return response()->json(['success' => true, 'data' => $reviews]);
    }

    /**
     * GET /api/clients/{id}/reviews
     * Review yang diterima oleh client (diberikan oleh freelancer).
     */
    public function clientReviews(int $clientId)
    {
        $reviews = Review::where('client_id', $clientId)
            ->byFreelancer()  // hanya review dari freelancer tentang client ini
            ->with('freelancer:id,name,avatar', 'task:id,title,category')
            ->latest()
            ->paginate(10);

        // Hitung average rating client
        $avgRating = Review::where('client_id', $clientId)
            ->byFreelancer()
            ->avg('rating') ?? 0;

        return response()->json([
            'success'    => true,
            'data'       => $reviews,
            'avg_rating' => round($avgRating, 2),
        ]);
    }

    /**
     * GET /api/offers/{offerId}/reviews
     * Semua review untuk sebuah offer (client + freelancer).
     */
    public function offerReviews(Request $request, int $offerId)
    {
        $offer = Offer::with('task')->findOrFail($offerId);
        $user  = $request->user();

        // Hanya pihak yang terlibat
        if ($offer->task->client_id !== $user->id && $offer->freelancer_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $reviews = Review::where('offer_id', $offerId)
            ->with(['client:id,name,avatar', 'freelancer:id,name,avatar'])
            ->get();

        // Beri tahu client/freelancer apakah mereka sudah review
        $myRole = ($offer->task->client_id === $user->id) ? 'client' : 'freelancer';
        $myReviewExists = $reviews->where('reviewer_role', $myRole)->isNotEmpty();

        return response()->json([
            'success'          => true,
            'data'             => $reviews,
            'my_review_exists' => $myReviewExists,
            'my_role'          => $myRole,
        ]);
    }

    // ─── Private helpers ─────────────────────────────────────────────────────

    private function updateFreelancerRating(int $freelancerId): void
    {
        // Hanya hitung review dari client
        $avg   = Review::where('freelancer_id', $freelancerId)->byClient()->avg('rating') ?? 0;
        $total = Review::where('freelancer_id', $freelancerId)->byClient()->count();
        $jobs  = Offer::where('freelancer_id', $freelancerId)->where('status', 'accepted')->count();

        FreelancerProfile::updateOrCreate(
            ['user_id' => $freelancerId],
            ['rating' => round($avg, 2), 'total_reviews' => $total, 'completed_jobs' => $jobs],
        );
    }
}
