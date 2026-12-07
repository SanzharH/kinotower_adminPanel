<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FilmController extends Controller
{
    public function index(Request $request): View
    {
        $query = Film::with(['country', 'categories'])->latest();

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->integer('country_id'));
        }

        if ($request->filled('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->integer('category_id'));
            });
        }

        return view('films.index', [
            'films' => $query->paginate(15)->withQueryString(),
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('films.form', [
            'film' => new Film(),
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $categoryIds = $data['categories'] ?? [];
        unset($data['categories']);

        $film = Film::create($data);
        $film->categories()->sync($categoryIds);

        return redirect()->route('admin.films.show', $film)
            ->with('success', 'Фильм добавлен.');
    }

    public function show(Film $film): View
    {
        $film->load(['country', 'categories', 'reviews.user', 'ratings.user']);

        return view('films.show', compact('film'));
    }

    public function edit(Film $film): View
    {
        $film->load('categories');

        return view('films.form', [
            'film' => $film,
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Film $film): RedirectResponse
    {
        $data = $this->validatedData($request);
        $categoryIds = $data['categories'] ?? [];
        unset($data['categories']);

        $film->update($data);
        $film->categories()->sync($categoryIds);

        return redirect()->route('admin.films.show', $film)
            ->with('success', 'Фильм обновлён.');
    }

    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return redirect()->route('admin.films.index')
            ->with('success', 'Фильм перемещён в удалённые.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'year_of_issue' => ['required', 'integer', 'min:1888', 'max:2100'],
            'age' => ['required', 'integer', 'min:0', 'max:255'],
            'link_img' => ['nullable', 'url', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url', 'max:255'],
            'link_video' => ['required', 'url', 'max:255'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
        ]);
    }
}
