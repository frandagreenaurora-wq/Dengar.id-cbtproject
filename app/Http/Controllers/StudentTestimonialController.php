<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentTestimonialController extends Controller
{
    /**
     * Store a newly created student testimonial.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $student = $user?->student;

        if (! $student || ! $student->progress()->exists()) {
            return redirect()
                ->route('user.dashboard')
                ->with('error', 'Testimoni hanya dapat dikirim setelah memiliki minimal 1 catatan progress konseling.');
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:500'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'is_anonymous' => ['sometimes', 'boolean'],
        ]);

        $isAnonymous = $request->boolean('is_anonymous');
        $displayName = $isAnonymous
            ? 'Siswa Anonim'
            : ($student->name ?? $user?->username ?? 'Siswa');

        Testimonial::create([
            'user_id' => $user->id,
            'display_name' => $displayName,
            'is_anonymous' => $isAnonymous,
            'rating' => (int) ($validated['rating'] ?? 5),
            'content' => $validated['content'],
            'status' => 'approved',
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Terima kasih! Testimonimu berhasil dikirim dan tampil di halaman utama.');
    }
}
