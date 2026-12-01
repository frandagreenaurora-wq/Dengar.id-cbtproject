<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StudentProfileController extends Controller
{
    /**
     * Display the authenticated student's profile and counseling progress timeline.
     */
    public function profile(): View
    {
        $user = Auth::user();
        $student = $user->student;

        $progressRecords = $student
            ? $student->progress()->with('counselor.user')->latest()->get()
            : collect();

        $nextSchedule = $student
            ? $student->progress()
                ->whereNotNull('next_schedule_date')
                ->where('next_schedule_date', '>=', now()->toDateString())
                ->orderBy('next_schedule_date')
                ->first()
            : null;

        $siswa = [
            'nama' => $student?->name ?? $user?->username ?? 'Siswa',
            'sekolah' => 'Sekolah',
            'nis' => $student?->student_number ?? '-',
            'kelas' => $student?->class_name ?? '-',
            'rayon' => $student?->rayon ?? '-',
            'email' => $user?->email ?? '-',

        ];

        $latestProgressWithStory = $progressRecords->first(function ($record) {
            return $record->followUp?->story;
        });
        $cerita = $latestProgressWithStory?->followUp?->story?->title ?? 'Belum ada cerita terkait';

        $perjalanan = $progressRecords->map(function ($record) {
            return [
                'tanggal' => $record->date?->format('d F Y')
                    ?? $record->session_date?->format('d F Y')
                    ?? '-',
                'judul' => $record->title ?? 'Sesi konseling',
                'deskripsi' => $record->notes ?? '',
                'status' => $record->progress_status ?? $record->status ?? '-',
                'selesai' => in_array($record->status, ['completed', 'done'], true)
                    || in_array($record->progress_status, ['completed', 'done'], true),
                'cerita' => $record->followUp?->story?->title,
            ];
        })->values()->all();

        if ($nextSchedule) {
            $jadwal = [
                'tanggal' => $nextSchedule->next_schedule_date?->format('l, d F Y') ?? '-',
                'waktu' => $nextSchedule->next_schedule ?? '-',
                'ruang' => 'Ruang BK',
                'pendamping' => $nextSchedule->counselor?->user?->username ?? 'Guru BK',
            ];
        } else {
            $jadwal = [
                'tanggal' => 'Belum ada jadwal',
                'waktu' => '-',
                'ruang' => '-',
                'pendamping' => '-',
            ];
        }

        return view('student.profile.index', [
            'user' => $user,
            'student' => $student,
            'progress' => $progressRecords,
            'progresses' => $progressRecords,
            'progressRecords' => $progressRecords,
            'timeline' => $progressRecords,
            'nextSchedule' => $nextSchedule,
            'next_schedule' => $nextSchedule,
            'upcomingSchedule' => $nextSchedule,
            'nextScheduleDate' => $nextSchedule?->next_schedule_date,
            'siswa' => $siswa,
            'cerita' => $cerita,
            'perjalanan' => $perjalanan,
            'jadwal' => $jadwal,
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Password updated successfully.');
    }
}
