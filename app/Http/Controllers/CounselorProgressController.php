<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Notification as NotificationModel;
use App\Models\Student;
use App\Models\StudentProgress;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CounselorProgressController extends Controller
{
    public function index(): View
    {
        $counselor = Auth::user()->counselor;

        $progresses = StudentProgress::query()
            ->where('counselor_id', $counselor?->id)
            ->with(['student.user', 'followUp.story'])
            ->latest()
            ->get();

        return view('counselor.progress.index', [
            'active' => 'hasilKonseling',
            'nama' => $counselor?->name ?? Auth::user()?->username ?? 'Konselor',
            'jabatan' => 'Guru BK',
            'progresses' => $progresses,
        ]);
    }

    public function create($student): View
    {
        if (! $student instanceof Student) {
            $student = Student::query()->findOrFail($student);
        }

        return view('counselor.progress.create', [
            'student' => $student,
        ]);
    }

    public function store(Request $request, $studentId): RedirectResponse
    {
        $counselor = Auth::user()->counselor;

        $student = Student::query()->findOrFail($studentId);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'session_date' => ['required_without:date', 'nullable', 'date'],
            'date' => ['required_without:session_date', 'nullable', 'date'],
            'progress_status' => ['required', 'string', 'in:Pemahaman Awal,Membaik,Memburuk,initial_understanding,improving,worsening,pemahaman_awal,membaik,memburuk'],
            'notes' => ['nullable', 'string'],
            'next_schedule' => ['nullable', 'string', 'max:255'],
            'next_schedule_date' => ['nullable', 'date'],
            'follow_up_id' => ['nullable', 'integer', 'exists:follow_ups,id'],
        ]);

        $sessionDate = $validated['session_date'] ?? $validated['date'] ?? null;
        $nextSchedule = $validated['next_schedule'] ?? null;
        if ($nextSchedule === null && ! empty($validated['next_schedule_date'])) {
            $nextSchedule = $validated['next_schedule_date'];
        }

        DB::transaction(function () use ($student, $counselor, $validated, $sessionDate, $nextSchedule) {
            StudentProgress::create([
                'student_id' => $student->id,
                'counselor_id' => $counselor?->id,
                'follow_up_id' => $validated['follow_up_id'] ?? null,
                'title' => $validated['title'],
                'date' => $sessionDate,
                'session_date' => $sessionDate,
                'progress_status' => $validated['progress_status'],
                'notes' => $validated['notes'] ?? null,
                'next_schedule_date' => $validated['next_schedule_date'] ?? null,
                'next_schedule' => $nextSchedule,
                'status' => 'completed',
            ]);

            if (! empty($validated['follow_up_id'])) {
                $followUp = FollowUp::query()->with('story')->find($validated['follow_up_id']);

                // Perbarui jadwal resmi follow-up agar mengikuti sesi terbaru
                if ($followUp) {
                    $followUp->update([
                        'schedule_date' => $sessionDate,
                        'notes' => $validated['notes'] ?? $followUp->notes,
                        'status' => 'scheduled',
                    ]);
                }

                $userId = $followUp?->story?->user_id;

                if ($userId) {
                    $message = 'Hasil konseling Anda telah disimpan silahkan lihat progress anda.';
                    if (! empty($validated['next_schedule_date']) || ! empty($nextSchedule)) {
                        $parts = [];
                        if (! empty($validated['next_schedule_date'])) {
                            $parts[] = Carbon::parse($validated['next_schedule_date'])->format('d M Y');
                        }
                        if (! empty($nextSchedule)) {
                            $parts[] = $nextSchedule;
                        }
                        $message .= ' Jadwal selanjutnya: '.implode(', ', $parts).'.';
                    }

                    NotificationModel::create([
                        'user_id' => $userId,
                        'follow_up_id' => $followUp->id,
                        'title' => 'Hasil Konseling',
                        'message' => $message,
                        'status' => 'unread',
                    ]);
                }
            }
        });

        return redirect()
            ->route('counselor.schedules.index', ['tab' => 'hasil'])
            ->with('success', 'Hasil konseling berhasil disimpan.');
    }
}
