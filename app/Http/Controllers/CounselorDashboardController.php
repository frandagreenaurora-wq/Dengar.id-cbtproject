<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CounselorDashboardController extends Controller
{
    /**
     * Display the counselor dashboard.
     */
    public function index(): View
    {
        return view('counselor.dashboard', [
            'user' => Auth::user(),
        ]);
    }
}
