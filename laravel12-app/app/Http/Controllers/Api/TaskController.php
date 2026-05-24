<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * GET /api/tasks
     * Semua task open, bisa filter by category/status/search.
     */
    public function index(Request $request)
    {
        $query = Task::with('client:id,name,username,avatar')
            ->withCount('offers');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }
        if ($request->filled('budget_max')) {
            $query->where('budget_min', '<=', $request->budget_max);
        }

        $tasks = $query->latest()->paginate($request->integer('per_page', 15));

        return response()->json(['success' => true, 'data' => $tasks]);
    }

    /**
     * POST /api/tasks
     * Buat task baru — hanya role client.
     */
    public function store(Request $request)
    {
        $this->authorizeRole($request, 'client');

        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'category'        => 'nullable|string|max:100',
            'budget_min'      => 'nullable|numeric|min:0',
            'budget_max'      => 'nullable|numeric|gte:budget_min',
            'deadline'        => 'nullable|date|after:today',
            'required_skills' => 'nullable|array',
            'required_skills.*' => 'string|max:50',
        ]);

        $task = Task::create(array_merge($validated, [
            'client_id' => $request->user()->id,
            'status'    => 'open',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Task berhasil dibuat.',
            'data'    => $task->load('client:id,name,username,avatar'),
        ], 201);
    }

    /**
     * GET /api/tasks/{id}
     */
    public function show(Request $request, int $id)
    {
        $task = Task::with([
            'client:id,name,username,avatar',
            'offers.freelancer:id,name,username,avatar',
            'offers.freelancer.freelancerProfile:user_id,rating,completed_jobs,skills',
        ])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $task]);
    }

    /**
     * PUT /api/tasks/{id}
     * Update task — hanya pemilik, dengan validasi transisi status.
     */
    public function update(Request $request, int $id)
    {
        $task = Task::findOrFail($id);

        if ($task->client_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'title'           => 'sometimes|string|max:255',
            'description'     => 'sometimes|string',
            'category'        => 'nullable|string|max:100',
            'budget_min'      => 'nullable|numeric|min:0',
            'budget_max'      => 'nullable|numeric|gte:budget_min',
            'deadline'        => 'nullable|date|after:today',
            'required_skills' => 'nullable|array',
            'status'          => 'sometimes|in:open,in_progress,completed,cancelled',
        ]);

        // ── Validasi transisi status ────────────────────────────────
        if (isset($validated['status'])) {
            $newStatus = $validated['status'];
            $current   = $task->status;

            // Transisi yang diizinkan (state machine)
            $allowed = [
                'open'        => ['in_progress', 'cancelled'],
                'in_progress' => ['completed', 'cancelled'],
                'completed'   => [],           // final state — tidak bisa diubah
                'cancelled'   => ['open'],     // bisa dibuka ulang
            ];

            if ($newStatus === $current) {
                // Sama — skip validasi, lanjut update field lain
                unset($validated['status']);
            } elseif (!in_array($newStatus, $allowed[$current] ?? [])) {
                return response()->json([
                    'success' => false,
                    'message' => "Tidak bisa mengubah status dari '$current' ke '$newStatus'.",
                    'allowed' => $allowed[$current] ?? [],
                ], 422);
            }

            // Validasi bisnis tambahan
            if ($newStatus === 'in_progress' && !$task->offers()->where('status', 'accepted')->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Task tidak bisa berstatus in_progress tanpa ada penawaran yang diterima.',
                ], 422);
            }
        }

        // ── Cegah edit field konten jika task sudah berjalan ─────────
        if (in_array($task->status, ['in_progress', 'completed'])) {
            $protectedFields = ['title', 'description', 'category', 'budget_min', 'budget_max', 'deadline', 'required_skills'];
            $attemptedEdits  = array_intersect(array_keys($validated), $protectedFields);
            if (!empty($attemptedEdits)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Task yang sedang berjalan atau sudah selesai tidak bisa diedit kontennya.',
                    'fields'  => array_values($attemptedEdits),
                ], 422);
            }
        }

        $task->update($validated);

        return response()->json(['success' => true, 'message' => 'Task diperbarui.', 'data' => $task]);
    }

    /**
     * DELETE /api/tasks/{id}
     * Hapus task — hanya pemilik, task harus 'open'.
     */
    public function destroy(Request $request, int $id)
    {
        $task = Task::findOrFail($id);

        if ($task->client_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        if ($task->status !== 'open') {
            return response()->json([
                'success' => false,
                'message' => 'Task yang sudah berjalan tidak bisa dihapus.',
            ], 422);
        }

        $task->delete();

        return response()->json(['success' => true, 'message' => 'Task dihapus.']);
    }


    /**
     * GET /api/my-tasks
     * Task milik client yang sedang login (termasuk accepted offer + freelancer).
     * Protected route — hanya bisa diakses dengan token valid.
     */
    public function mine(Request $request)
    {
        $query = Task::with([
                'client:id,name,username,avatar',
                'acceptedOffer.freelancer:id,name,username,avatar',
            ])
            ->withCount('offers')
            ->where('client_id', $request->user()->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        $tasks = $query->latest()->paginate($request->integer('per_page', 50));

        return response()->json(['success' => true, 'data' => $tasks]);
    }

    // ─── Helper ──────────────────────────────────────────────────────────────

    private function authorizeRole(Request $request, string $role): void
    {
        if ($request->user()->role !== $role) {
            abort(403, "Hanya {$role} yang bisa melakukan aksi ini.");
        }
    }
}
