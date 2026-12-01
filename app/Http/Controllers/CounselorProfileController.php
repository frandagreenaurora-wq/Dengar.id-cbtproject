<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CounselorProfileController extends Controller
{
    public function profile(): View
    {
        $user = Auth::user();
        $counselor = $user?->counselor;

        return view('counselor.profile.index', [
            'user' => $user,
            'counselor' => $counselor,
            'nama' => $counselor?->name ?? $user?->username ?? 'Konselor',
            'jabatan' => 'Guru BK',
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
