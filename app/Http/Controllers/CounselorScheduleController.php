<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Notification;
use App\Models\StudentProgress;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CounselorScheduleController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $counselor = $user?->counselor;

        $followUps = FollowUp::query()
            ->where('counselor_id', $counselor?->id)
            ->where('consent_status', 'approved')
            ->with(['story.user.student', 'story.category'])
            ->latest()
            ->get();

        $progresses = StudentProgress::query()
            ->where('counselor_id', $counselor?->id)
            ->with(['student.user', 'followUp.story'])
            ->latest()
            ->get();

        return view('counselor.schedules.index', [
            'active' => 'jadwal',
            'nama' => $counselor?->name ?? $user?->username ?? 'Konselor',
            'jabatan' => 'Guru BK',
            'followUps' => $followUps,
            'progresses' => $progresses,
        ]);
    }

    public function storeSchedule(Request $request, $followUpId): RedirectResponse
    {
        $counselor = Auth::user()->counselor;

        $followUp = FollowUp::query()
            ->where('id', $followUpId)
            ->where('counselor_id', $counselor?->id)
            ->with('story.user')
            ->firstOrFail();

        if ($followUp->consent_status !== 'approved') {
            return back()->with('error', 'Jadwal hanya dapat dibuat setelah siswa menyetujui follow-up.');
        }

        $validated = $request->validate([
            'schedule_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $followUp->update([
            'schedule_date' => $validated['schedule_date'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'scheduled', //perubahan status follow-up menjadi scheduled
        ]);

        $student = $followUp->story?->user;

        if ($student) {
            $date = Carbon::parse($validated['schedule_date'])->format('d M Y');

            Notification::create([
                'user_id' => $student->id,
                'follow_up_id' => $followUp->id,
                'title' => 'Jadwal Konseling',
                'message' => "Jadwal konseling Anda ditetapkan pada {$date}. Lokasi: Tatap Muka di Ruang BK Sekolah. "
                    .($validated['notes'] ? 'Catatan: '.$validated['notes'] : ''),
                'status' => 'unread',
            ]);
        }

        return redirect()
            ->route('counselor.schedules.index')
            ->with('success', 'Jadwal konseling berhasil disimpan dan siswa diberitahu.');
    }
}
