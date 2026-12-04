<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Story;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function index(): View
    {
        $user = Auth::user();
        abort_unless($user, 403);
        $student = $user?->student;

        $nama = $student?->name ?? $user?->username ?? 'Siswa';
        $kelas = $student?->class_name
            ? trim($student->class_name.($student->rayon ? ' · '.$student->rayon : ''))
            : 'Siswa';
        $tanggal = Carbon::now()->locale('id')->translatedFormat('l, d F Y');

        $notifBaru = $user?->notifications()->where('status', '!=', 'read')->count() ?? 0;
        $notifInfo = $notifBaru > 0
            ? $notifBaru.' notifikasi menunggu jawaban'
            : 'Tidak ada notifikasi baru';

        $ceritaCount = $user?->stories()->count() ?? 0;
        $ceritaInfo = $ceritaCount > 0
            ? 'Identitasmu sesuai persetujuanmu'
            : 'Belum ada cerita terkirim';

        $ceritaTerbaru = ($user?->stories()->latest()->take(2)->get() ?? collect())
            ->map(function (Story $story) {
                return [
                    'id' => $story->id,
                    'judul' => $story->title,
                    'meta' => ($story->category?->name ?? 'Tanpa kategori').' · '.$story->created_at?->format('d F Y'),
                    'status' => $this->storyStatusLabel($story),
                ];
            })
            ->values()
            ->all();

        $scheduled = FollowUp::query()
            ->whereHas('story', fn ($q) => $q->where('user_id', $user?->id))
            ->where('status', 'scheduled')
            ->orderBy('schedule_date')
            ->with(['counselor.user'])
            ->get();

        $jadwalCount = $scheduled->count();
        $jadwalInfo = $jadwalCount > 0
            ? $scheduled->first()->schedule_date?->format('l, d F').' · '.($scheduled->first()->schedule_date?->format('H:i') ?? '')
            : 'Belum ada jadwal konseling';

        $first = $scheduled->first();
        $jadwalTerdekat = $first ? [
            'bulan' => $first->schedule_date?->format('M'),
            'tanggal' => $first->schedule_date?->format('d'),
            'judul' => 'Konseling lanjutan',
            'guru' => 'Bersama '.($first->counselor?->user?->username ?? 'Guru BK'),
            'waktu' => $first->schedule_date?->format('H:i').' WIB',
            'ruang' => 'Ruang BK · Gedung utama',
        ] : null;

        $hasProgress = $student ? $student->progress()->exists() : false;
        $myTestimonials = $user?->testimonials()->latest()->take(3)->get() ?? collect();

        return view('student.dashboard', [
            'user' => $user,
            'active' => 'beranda',
            'nama' => $nama,
            'kelas' => $kelas,
            'tanggal' => $tanggal,
            'notifBaru' => $notifBaru,
            'notifInfo' => $notifInfo,
            'jadwalCount' => $jadwalCount,
            'jadwalInfo' => $jadwalInfo,
            'ceritaCount' => $ceritaCount,
            'ceritaInfo' => $ceritaInfo,
            'ceritaTerbaru' => $ceritaTerbaru,
            'jadwalTerdekat' => $jadwalTerdekat,
            'hasProgress' => $hasProgress,
            'myTestimonials' => $myTestimonials,
        ]);
    }

    private function storyStatusLabel(Story $story): string
    {
        if ($story->followUps()->exists()) {
            return 'Ditanggapi';
        }

        return match ($story->status) {
            'pending' => 'Diproses',
            'approved' => 'Disetujui',
            default => ucfirst((string) $story->status),
        };
    }
}
