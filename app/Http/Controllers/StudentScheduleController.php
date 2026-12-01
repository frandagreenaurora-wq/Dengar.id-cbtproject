<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentScheduleController extends Controller
{
    /**
     * Display upcoming counseling schedules for the authenticated student.
     */
    public function index(): View
    {
        $schedules = FollowUp::query()
            ->whereHas('story', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->where('status', 'scheduled')
            ->with(['story.category', 'counselor.user'])
            ->orderBy('schedule_date')
            ->get();

        return view('student.schedules.index', [
            'schedules' => $schedules,
        ]);
    }
}
