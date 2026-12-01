<?php

namespace App\Http\Controllers;

use App\Models\StoryCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StoryCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = (string) $request->string('search');

        $categories = StoryCategory::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $kategoriStats = DB::select(
            'SELECT story_categories.id, story_categories.name, COUNT(stories.id) AS total
             FROM story_categories
             LEFT JOIN stories ON stories.story_category_id = story_categories.id
             GROUP BY story_categories.id, story_categories.name
             HAVING COUNT(stories.id) >= ?
             ORDER BY total DESC',
            [0]
        );

        return view('admin.story-categories.index', [
            'categories' => $categories,
            'search' => $search,
            'kategoriStats' => $kategoriStats,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:story_categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        StoryCategory::create($validated);

        return redirect()->route('admin.story-categories.index')->with('success', 'Category created successfully.');
    }

    public function update(Request $request, StoryCategory $storyCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:story_categories,name,'.$storyCategory->id],
            'description' => ['nullable', 'string'],
        ]);

        $storyCategory->update($validated);

        return redirect()->route('admin.story-categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(StoryCategory $storyCategory): RedirectResponse
    {
        $storyCategory->delete();

        return redirect()->route('admin.story-categories.index')->with('success', 'Category deleted successfully.');
    }
}
