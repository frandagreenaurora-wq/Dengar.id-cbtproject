<?php

namespace App\Http\Controllers;

use App\Models\Notification as NotificationModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentNotificationController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $student = $user?->student;

        $notifications = $user?->notifications()->with('followUp.story', 'followUp.counselor.user')->latest()->get() ?? collect();

        $mapped = $notifications->map(function (NotificationModel $notification) {
            $followUp = $notification->followUp;
            $story = $followUp?->story;
            $counselorName = $followUp?->counselor?->user?->username ?? 'Guru BK';

            $type = $notification->title === 'Permintaan Follow-up Konseling' ? 'identitas' : 'jadwal';

            $status = match (true) {
                $type !== 'identitas' => 'informasi',
                $notification->status === 'confirmed' => 'dikonfirmasi',
                $notification->status === 'postponed' => 'ditunda',
                default => 'menunggu',
            };

            return [
                'id' => $notification->id,
                'tipe' => $type,
                'judul' => $notification->title,
                'pengirim' => $counselorName,
                'tanggal' => $notification->created_at?->format('d F Y') ?? '',
                'cerita' => $story?->title ?? '-',
                'pesan' => $notification->message,
                'status' => $status,
            ];
        })->values()->all();

        $jumlahBaru = collect($mapped)->where('status', 'menunggu')->count();

        return view('student.notifications.index', [
            'active' => 'notifikasi',
            'nama' => $student?->name ?? $user?->username ?? 'Siswa',
            'kelas' => $student?->class_name
                ? trim($student->class_name.($student->rayon ? ' · '.$student->rayon : ''))
                : 'Siswa',
            'notifikasi' => $mapped,
            'jumlahBaru' => $jumlahBaru,
        ]);
    }

    public function confirm(int $id): RedirectResponse
    {
        $notification = Auth::user()?->notifications()->with('followUp.story')->findOrFail($id);

        $notification->update(['status' => 'confirmed']);

        $followUp = $notification->followUp;
        if ($followUp) {
            $followUp->update([
                'consent_status' => 'approved',
                'student_id' => $followUp->student_id ?? $followUp->story?->user?->student?->id,
            ]);

            $story = $followUp->story;
            if ($story) {
                $story->update([
                    'identity_disclosure_status' => 'disclosed',
                    'identity_disclosed_at' => now(),
                ]);
            }
        }

        return redirect()
            ->route('student.notifications.index')
            ->with('success', 'Permintaan telah dikonfirmasi.');
    }

    public function postpone(int $id): RedirectResponse
    {
        $notification = Auth::user()?->notifications()->findOrFail($id);

        $notification->update(['status' => 'postponed']);

        return redirect()
            ->route('student.notifications.index')
            ->with('success', 'Notifikasi ditunda.');
    }
}
