<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FreelancerProfile;
use App\Models\User;
use Illuminate\Http\Request;

class FreelancerController extends Controller
{
    /**
     * GET /api/freelancers
     * Daftar freelancer + filter skills/rating/keyword.
     */
    public function index(Request $request)
    {
        $query = FreelancerProfile::with('user:id,name,username,avatar,role')
            ->whereHas('user', fn($q) => $q->where('role', 'freelancer')->where('status', 'active'));

        if ($request->filled('skill')) {
            $query->whereJsonContains('skills', $request->skill);
        }
        if ($request->filled('min_rating')) {
            $query->where('rating', '>=', $request->min_rating);
        }
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('username', 'like', "%{$request->search}%");
            })->orWhere('bio', 'like', "%{$request->search}%");
        }
        if ($request->filled('max_rate')) {
            $query->where('hourly_rate', '<=', $request->max_rate);
        }

        $sort = $request->input('sort', 'rating');
        $allowedSorts = ['rating', 'completed_jobs', 'hourly_rate', 'total_reviews'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderByDesc($sort);
        }

        $freelancers = $query->paginate($request->integer('per_page', 15));

        return response()->json(['success' => true, 'data' => $freelancers]);
    }

    /**
     * GET /api/freelancers/{id}
     * Profil detail freelancer by user_id.
     */
    public function show(int $id)
    {
        $user = User::where('id', $id)
            ->where('role', 'freelancer')
            ->where('status', 'active')
            ->firstOrFail();

        $profile = FreelancerProfile::where('user_id', $id)->firstOrCreate(['user_id' => $id]);

        return response()->json([
            'success' => true,
            'data'    => [
                'user'    => $user->toApiResponse(),
                'profile' => $profile,
            ],
        ]);
    }

    /**
     * PUT /api/freelancers/profile
     * Freelancer update profil sendiri.
     */
    public function updateProfile(Request $request)
    {
        if ($request->user()->role !== 'freelancer') {
            return response()->json(['success' => false, 'message' => 'Hanya freelancer yang bisa mengakses ini.'], 403);
        }

        $validated = $request->validate([
            'bio'         => 'nullable|string|max:1000',
            'skills'      => 'nullable|array',
            'skills.*'    => 'string|max:50',
            'location'    => 'nullable|string|max:100',
            'hourly_rate' => 'nullable|numeric|min:0',
        ]);

        $profile = FreelancerProfile::updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Profil diperbarui.',
            'data'    => $profile,
        ]);
    }
}
