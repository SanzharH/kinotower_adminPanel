<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryFilmController extends Controller
{
    public function index(Film $film): View
    {
        return view('film-categories.index', [
            'film' => $film,
            'categories' => $film->categories()->orderBy('name')->get(),
        ]);
    }

    public function create(Film $film): View
    {
        $attachedIds = $film->categories()->pluck('categories.id');

        return view('film-categories.create', [
            'film' => $film,
            'categories' => Category::whereNotIn('id', $attachedIds)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request, Film $film): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $film->categories()->syncWithoutDetaching([$data['category_id']]);

        return redirect()->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр привязан к фильму.');
    }

    public function destroy(Film $film, Category $category): RedirectResponse
    {
        $film->categories()->detach($category->id);

        return redirect()->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр отвязан от фильма.');
    }
}
