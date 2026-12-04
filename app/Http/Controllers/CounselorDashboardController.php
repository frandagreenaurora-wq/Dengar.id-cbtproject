<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Story;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CounselorDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $counselor = $user?->counselor;

        $nama = $counselor?->name ?? $user?->username ?? 'Konselor';
        $jabatan = 'Guru BK';
        $sapaan = 'Ibu/Bapak '.explode(' ', trim($nama))[0];
        $jam = (int) now()->format('H');
        $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
        $tanggal = Carbon::now()->locale('id')->translatedFormat('l, d F Y');

        $ceritaMasuk = Story::query()->count();
        $ceritaMasukInfo = 'Cerita dalam kotak masuk';

        $ceritaBaru = Story::query()->doesntHave('followUps')->count();
        $siapDijadwalkan = FollowUp::query()
            ->where('counselor_id', $counselor?->id)
            ->where('consent_status', 'approved')
            ->where('status', '!=', 'scheduled')
            ->count();
        $notifBaru = $ceritaBaru + $siapDijadwalkan;

        $tindakLanjut = FollowUp::query()
            ->where('counselor_id', $counselor?->id)
            ->where('consent_status', 'pending')
            ->count();
        $tindakLanjutInfo = 'Menunggu persetujuan identitas';

        $scheduled = FollowUp::query()
            ->where('counselor_id', $counselor?->id)
            ->where('status', 'scheduled')
            ->with(['story.user.student', 'story.category'])
            ->orderBy('schedule_date')
            ->get();

        $jadwalCount = $scheduled->count();
        $jadwalInfo = 'Pertemuan mendatang di Ruang BK';

        $ceritaPerhatian = Story::query()
            ->with(['category', 'followUps'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function (Story $story) {
                $followUp = $story->followUps->first();

                $status = 'diproses';
                if ($followUp) {
                    $status = match ($followUp->consent_status) {
                        'pending' => 'menunggu',
                        'rejected' => 'ditolak',
                        'approved' => ($followUp->status === 'scheduled' ? 'ditanggapi' : 'diproses'),
                        default => 'diproses',
                    };
                }

                return [
                    'id' => $story->id,
                    'judul' => $story->title,
                    'kode' => 'C-'.str_pad((string) $story->id, 3, '0', STR_PAD_LEFT),
                    'kategori' => $story->category?->name ?? '-',
                    'status' => $status,
                ];
            })
            ->values()
            ->all();

        $first = $scheduled->first();
        $jadwalTerdekat = $first ? [
            'id' => $first->id,
            'tanggal' => $first->schedule_date?->format('d F Y') ?? '-',
            'siswa' => $first->story?->user?->student?->name ?? $first->story?->user?->username ?? 'Siswa',
            'topik' => $first->story?->title ?? 'Konseling',
            'ruang' => 'Ruang BK',
            'catatan' => $first->notes ?: 'Identitas dibuka dengan persetujuan siswa.',
        ] : null;

        return view('counselor.dashboard', [
            'active' => 'beranda',
            'nama' => $nama,
            'jabatan' => $jabatan,
            'sapaan' => $sapaan,
            'salam' => $salam,
            'tanggal' => $tanggal,
            'ceritaMasuk' => $ceritaMasuk,
            'ceritaMasukInfo' => $ceritaMasukInfo,
            'ceritaBaru' => $ceritaBaru,
            'siapDijadwalkan' => $siapDijadwalkan,
            'notifBaru' => $notifBaru,
            'tindakLanjut' => $tindakLanjut,
            'tindakLanjutInfo' => $tindakLanjutInfo,
            'jadwalCount' => $jadwalCount,
            'jadwalInfo' => $jadwalInfo,
            'ceritaPerhatian' => $ceritaPerhatian,
            'statusLabel' => [
                'menunggu' => 'Menunggu',
                'ditolak' => 'Ditolak',
                'diproses' => 'Diproses',
                'ditanggapi' => 'Ditanggapi',
            ],
            'jadwalTerdekat' => $jadwalTerdekat,
        ]);
    }
}
