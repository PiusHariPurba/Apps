<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FreelancerProfile;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    // Ukuran & tipe yang diizinkan
    private const MAX_SIZE_KB     = 5120;   // 5 MB
    private const ALLOWED_IMAGES  = ['jpg', 'jpeg', 'png', 'webp'];
    private const ALLOWED_DOCS    = ['pdf', 'doc', 'docx', 'zip', 'rar'];

    /**
     * POST /api/upload
     *
     * Query param `type`:
     *   - avatar      → ganti avatar user (jpg/png/webp, max 2MB)
     *   - portfolio   → tambah item portfolio freelancer
     *   - work_result → upload hasil kerja ke offer tertentu
     *   - attachment  → file umum untuk pesan atau task (return URL saja)
     */
    public function upload(Request $request)
    {
        $type = $request->input('type', 'attachment');

        $request->validate([
            'file' => [
                'required',
                'file',
                'max:' . self::MAX_SIZE_KB,
                $this->mimeRule($type),
            ],
            'offer_id' => 'required_if:type,work_result|exists:offers,id',
        ]);

        $file      = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $disk      = 'public';

        $folder = match ($type) {
            'avatar'      => 'avatars',
            'portfolio'   => 'portfolios',
            'work_result' => 'work_results',
            default       => 'attachments',
        };

        $filename = Str::uuid() . '.' . $extension;
        $path     = $file->storeAs($folder, $filename, $disk);
        $url      = Storage::disk($disk)->url($path);

        // ── Side effects ───────────────────────────────────────────────────
        switch ($type) {
            case 'avatar':
                // Hapus avatar lama jika ada
                $old = $request->user()->avatar;
                if ($old) {
                    Storage::disk($disk)->delete(str_replace('/storage/', '', $old));
                }
                $request->user()->update(['avatar' => $url]);
                break;

            case 'portfolio':
                $profile   = FreelancerProfile::firstOrCreate(['user_id' => $request->user()->id]);
                $portfolio = $profile->portfolio ?? [];
                $portfolio[] = ['url' => $url, 'name' => $file->getClientOriginalName(), 'uploaded_at' => now()->toDateTimeString()];
                $profile->update(['portfolio' => $portfolio]);
                break;

            case 'work_result':
                $offer = Offer::where('id', $request->offer_id)
                    ->where('freelancer_id', $request->user()->id)
                    ->firstOrFail();
                $offer->update(['work_result' => $url]);
                break;
        }

        return response()->json([
            'success' => true,
            'message' => 'File berhasil diupload.',
            'data'    => [
                'url'       => $url,
                'type'      => $type,
                'filename'  => $filename,
                'original'  => $file->getClientOriginalName(),
                'size_kb'   => round($file->getSize() / 1024, 2),
            ],
        ], 201);
    }

    // ─── Helper ──────────────────────────────────────────────────────────────

    private function mimeRule(string $type): string
    {
        $allowed = match ($type) {
            'avatar'    => implode(',', self::ALLOWED_IMAGES),
            'portfolio' => implode(',', array_merge(self::ALLOWED_IMAGES, self::ALLOWED_DOCS)),
            default     => implode(',', array_merge(self::ALLOWED_IMAGES, self::ALLOWED_DOCS)),
        };

        return 'mimes:' . $allowed;
    }
}
