<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Offer;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    // ─────────────────────────────────────────────────────────────────────
    // GET /api/freelancer/progress
    // Dashboard utama progres freelancer — stats + proyek + aktivitas
    // ─────────────────────────────────────────────────────────────────────
    public function dashboard(Request $request)
    {
        $freelancer = $request->user();

        // Semua offer yang diterima (= proyek aktif freelancer ini)
        $activeOffers = Offer::where('freelancer_id', $freelancer->id)
            ->where('status', 'accepted')
            ->with([
                'task:id,title,deadline,status,client_id',
                'task.client:id,name',
            ])
            ->get();

        // ── Statistik ──────────────────────────────────────────────────
        $activeJobs = $activeOffers->count();

        $nearestDeadlines = $activeOffers->filter(function ($offer) {
            $deadline = $offer->task?->deadline;
            if (!$deadline) return false;
            $date = \Carbon\Carbon::parse($deadline);
            return $date->isFuture() && $date->diffInDays(now()) <= 3;
        })->count();

        // ── Running projects ───────────────────────────────────────────
        $runningProjects = $activeOffers
            ->filter(fn($o) => !in_array($o->work_status, ['completed']))
            ->sortBy(fn($o) => $o->task?->deadline ?? '9999')
            ->values()
            ->map(fn($o) => $this->formatProject($o));

        // ── Aktivitas terbaru (dari notifikasi user ini) ───────────────
        $activities = Notification::where('user_id', $freelancer->id)
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($n) => [
                'type'        => $n->type,
                'title'       => $n->title,
                'description' => $n->body,
                'time_ago'    => $this->timeAgo($n->created_at),
                'is_active'   => !$n->read_at,
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'active_jobs'       => $activeJobs,
                'nearest_deadlines' => $nearestDeadlines,
                'running_projects'  => $runningProjects,
                'recent_activities' => $activities,
            ],
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────
    // PUT /api/offers/{offerId}/progress
    // Freelancer update progres, status, dan catatan — klien bisa lihat
    // ─────────────────────────────────────────────────────────────────────
    public function update(Request $request, int $offerId)
    {
        $offer = Offer::where('id', $offerId)
            ->where('freelancer_id', $request->user()->id)
            ->where('status', 'accepted')
            ->with('task.client')
            ->firstOrFail();

        $validated = $request->validate([
            'progress_percent' => 'required|integer|min:0|max:100',
            'work_status'      => 'required|in:on_track,in_progress,revision,completed',
            'progress_notes'   => 'nullable|string|max:1000',
        ]);

        $oldPercent   = $offer->progress_percent;
        $oldWorkStatus = $offer->work_status;

        $offer->update([
            'progress_percent'    => $validated['progress_percent'],
            'work_status'         => $validated['work_status'],
            'progress_notes'      => $validated['progress_notes'] ?? null,
            'progress_updated_at' => now(),
        ]);

        // Jika sudah 100% completed, ubah status task juga
        if ($validated['work_status'] === 'completed' && $validated['progress_percent'] === 100) {
            $offer->task->update(['status' => 'submitted']);
        }

        // ── Kirim notifikasi ke CLIENT ─────────────────────────────────
        $freelancerName = $request->user()->name;
        $taskTitle      = $offer->task->title;
        $clientId       = $offer->task->client_id;

        $notifBody = match ($validated['work_status']) {
            'revision'  => "{$freelancerName} menandai \"{$taskTitle}\" perlu revisi.",
            'completed' => "{$freelancerName} menyelesaikan \"{$taskTitle}\". Silakan periksa hasilnya.",
            default     => "{$freelancerName} memperbarui progres \"{$taskTitle}\" menjadi {$validated['progress_percent']}%.",
        };

        Notification::send(
            userId: $clientId,
            type:   'progress_update',
            title:  'Pembaruan Progres Proyek',
            body:   $notifBody,
            data:   [
                'offer_id'         => $offer->id,
                'task_id'          => $offer->task_id,
                'progress_percent' => $validated['progress_percent'],
                'work_status'      => $validated['work_status'],
            ],
        );

        return response()->json([
            'success' => true,
            'message' => 'Progres berhasil diperbarui.',
            'data'    => $this->formatProject($offer->fresh(['task.client'])),
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────────────────────────────

    private function formatProject(Offer $offer): array
    {
        $task     = $offer->task;
        $deadline = $task?->deadline;

        // Hitung info deadline
        $deadlineInfo = 'Tidak ada deadline';
        $deadlineType = 'days_left';

        if ($deadline) {
            $date     = \Carbon\Carbon::parse($deadline);
            $daysLeft = (int) now()->diffInDays($date, false);

            if ($daysLeft < 0) {
                $deadlineInfo = 'Sudah melewati deadline';
                $deadlineType = 'warning';
            } elseif ($daysLeft === 0) {
                $deadlineInfo = 'Deadline hari ini!';
                $deadlineType = 'warning';
            } elseif ($daysLeft <= 3) {
                $deadlineInfo = "Selesai dalam {$daysLeft} hari";
                $deadlineType = 'warning';
            } else {
                $deadlineInfo = "Selesai dalam {$daysLeft} hari";
                $deadlineType = 'days_left';
            }
        }

        // Jika work_status revision → tampilkan teks khusus
        if ($offer->work_status === 'revision') {
            $deadlineInfo = 'Perlu tindakan segera';
            $deadlineType = 'warning';
        }

        return [
            'offer_id'          => $offer->id,
            'task_id'           => $task?->id,
            'title'             => $task?->title ?? 'Proyek',
            'client_name'       => $task?->client?->name ?? 'Client',
            'work_status'       => $offer->work_status ?? 'on_track',
            'progress_percent'  => $offer->progress_percent ?? 0,
            'progress_notes'    => $offer->progress_notes,
            'deadline_info'     => $deadlineInfo,
            'deadline_type'     => $deadlineType,
            'deadline_raw'      => $deadline,
            'price'             => $offer->price,
        ];
    }

    private function timeAgo(?\Carbon\Carbon $date): string
    {
        if (!$date) return 'Baru';
        $diff = now()->diff($date);
        if ($diff->i < 60 && $diff->h === 0 && $diff->d === 0) return "{$diff->i} menit lalu";
        if ($diff->h < 24 && $diff->d === 0)                    return "{$diff->h} jam lalu";
        if ($diff->days === 1)                                   return 'Kemarin';
        return "{$diff->days} hari lalu";
    }
}
