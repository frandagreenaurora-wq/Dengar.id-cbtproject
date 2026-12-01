<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\StoryCategory;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StoryController extends Controller
{
    /**
     * Display a listing of the authenticated student's stories.
     */
    public function index(): View
    {
        $stories = Story::query()
            ->where('user_id', Auth::id())
            ->with('category')
            ->latest()
            ->get();

        $user = Auth::user();
        $student = $user?->student;

        return view('student.stories.index', [
            'stories' => $stories,
            'nama' => $student?->name ?? $user?->username ?? 'Siswa',
            'kelas' => $student?->class_name
                ? trim($student->class_name.($student->rayon ? ' · '.$student->rayon : ''))
                : 'Siswa',
        ]);
    }

    /**
     * Display the specified story for the authenticated student.
     */
    public function show(Story $story): View
    {
        abort_unless($story->user_id === Auth::id(), 403);

        $story->load(['category', 'followUps.counselor.user']);

        $user = Auth::user();
        $student = $user?->student;

        return view('student.stories.show', [
            'story' => $story,
            'nama' => $student?->name ?? $user?->username ?? 'Siswa',
            'kelas' => $student?->class_name
                ? trim($student->class_name.($student->rayon ? ' · '.$student->rayon : ''))
                : 'Siswa',
        ]);
    }

    /**
     * Show the form for creating a new story.
     */
    public function create(): View
    {
        $user = Auth::user();
        $student = $user?->student;

        $categories = StoryCategory::query()
            ->orderBy('name')
            ->get();

        return view('student.stories.create', [
            'categories' => $categories,
            'nama' => $student?->name ?? $user?->username ?? 'Siswa',
            'kelas' => $student?->class_name
                ? trim($student->class_name.($student->rayon ? ' · '.$student->rayon : ''))
                : 'Siswa',
        ]);
    }

    /**
     * Store a newly created story in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $categoryId = $request->input('story_category_id', $request->input('category_id'));
        $request->merge(['story_category_id' => $categoryId]);

        $validated = $request->validate([
            'story_category_id' => ['required', 'integer', 'exists:story_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_anonymous' => ['sometimes', 'boolean'],
        ]);

        $user = Auth::user();
        if ($user && ! $user->student) {
            Student::create([
                'user_id' => $user->id,
                'name' => $user->username,
            ]);
        }

        Story::create([
            'user_id' => Auth::id(),
            'story_category_id' => (int) $validated['story_category_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_anonymous' => true, // cerita dikirim anonim; identitas dibagikan setelah persetujuan siswa
            'status' => 'pending',
        ]);

        return redirect()
            ->route('student.stories.index')
            ->with('success', 'Ceritamu berhasil dikirim. Terima kasih sudah bercerita.');
    }
}
