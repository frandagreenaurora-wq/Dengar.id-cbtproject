<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Notification;
use App\Models\Story;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CounselorStoryController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $counselor = $user?->counselor;

        $stories = Story::query()
            ->with(['category', 'user.student', 'followUps'])
            ->latest()
            ->get();

        $cerita = $stories->map(function (Story $story) {
            $followUp = $story->followUps->first();

            $status = 'menunggu';
            if ($followUp) {
                $status = match ($followUp->consent_status) {
                    'rejected' => 'ditolak',
                    'approved' => 'disetujui',
                    default => 'menunggu',
                };
            } elseif ($story->status !== 'pending') {
                $status = 'disetujui';
            }

            $siswa = null;
            if ($followUp && $followUp->consent_status === 'approved' && $story->user) {
                $student = $story->user->student;
                $siswa = trim(($story->user->username ?? 'Siswa')
                    .($student?->student_number ? ' - NIS: '.$student->student_number : '')
                    .($student?->rayon ? ' - Rayon: '.$student->rayon : ''));
            }

            return [
                'id' => $story->id,
                'kategori' => $story->category?->name ?? '-',
                'kode' => 'C-'.str_pad((string) $story->id, 3, '0', STR_PAD_LEFT),
                'tanggal' => $story->created_at?->format('d F Y') ?? '-',
                'judul' => $story->title,
                'isi' => Str::limit($story->content, 160),
                'status' => $status,
                'siswa' => $siswa,
            ];
        })->values()->all();

        return view('counselor.stories.index', [
            'active' => 'kotakMasuk',
            'nama' => $counselor?->name ?? $user?->username ?? 'Konselor',
            'jabatan' => 'Guru BK',
            'cerita' => $cerita,
            'statusLabel' => [
                'menunggu' => 'Menunggu',
                'ditolak' => 'Ditolak',
                'disetujui' => 'Disetujui',
            ],
            'infoBanner' => 'Cerita anonim secara bawaan. Identitas siswa hanya terbuka setelah permintaan disetujui.',
        ]);
    }

    public function show($id): View
    {
        $user = Auth::user();
        $counselor = $user?->counselor;

        $story = Story::query()
            ->with(['category', 'user.student', 'followUps'])
            ->findOrFail($id);

        $followUp = $story->followUps->first();

        $identitasTerbuka = (bool) ($followUp && $followUp->consent_status === 'approved');

        $siswa = null;
        if ($identitasTerbuka && $story->user) {
            $student = $story->user->student;
            $siswa = trim(($story->user->username ?? 'Siswa')
                .($student?->student_number ? ' - NIS: '.$student->student_number : '')
                .($student?->rayon ? ' - Rayon: '.$student->rayon : ''));
        }

        $cerita = [
            'id' => $story->id,
            'kategori' => $story->category?->name ?? '-',
            'kode' => 'C-'.str_pad((string) $story->id, 3, '0', STR_PAD_LEFT),
            'judul' => $story->title,
            'tanggal' => $story->created_at?->format('d F Y') ?? '-',
            'isi' => $story->content,
            'identitas_terbuka' => $identitasTerbuka,
            'siswa' => $siswa,
            'followup_status' => $followUp?->status,
            'followup_consent' => $followUp?->consent_status,
            'has_followup' => (bool) $followUp,
        ];

        return view('counselor.stories.show', [
            'active' => 'kotakMasuk',
            'nama' => $counselor?->name ?? $user?->username ?? 'Konselor',
            'jabatan' => 'Guru BK',
            'cerita' => $cerita,
        ]);
    }

    public function requestFollowUp(Request $request, $storyId): RedirectResponse
    {
        $story = Story::query()->with('user.student')->findOrFail($storyId);
        $counselor = Auth::user()->counselor;

        $student = $story->user?->student;

        $followUp = FollowUp::create([
            'story_id' => $story->id,
            'counselor_id' => $counselor?->id,
            'student_id' => $student?->id,
            'status' => 'pending',
            'consent_status' => 'pending',
            'notes' => $request->input('notes'),
        ]);

        $story->update([
            'status' => 'ditanggapi',
            'identity_disclosure_status' => 'requested',
            'identity_requested_at' => now(),
        ]);

        if ($story->user) {
            Notification::create([
                'user_id' => $story->user->id,
                'follow_up_id' => $followUp->id,
                'title' => 'Permintaan Follow-up Konseling',
                'message' => 'Konselor meminta persetujuan untuk melakukan follow-up pada cerita Anda. Silakan setujui atau tolak permintaan ini.',
                'status' => 'unread',
            ]);
        }

        return redirect()
            ->route('counselor.stories.index')
            ->with('success', 'Permintaan follow-up berhasil dikirim dan notifikasi terkirim.');
    }
}
