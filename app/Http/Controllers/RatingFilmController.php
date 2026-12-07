<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatingFilmController extends Controller
{
    public function index(Request $request): View
    {
        $query = Rating::with(['film', 'user'])->latest();

        if ($request->filled('film_id')) {
            $query->where('film_id', $request->integer('film_id'));
        }

        return view('ratings.index', [
            'ratings' => $query->paginate(20)->withQueryString(),
            'films' => Film::orderBy('name')->get(),
            'selectedFilm' => $request->input('film_id'),
        ]);
    }

    public function byFilm(Film $film): View
    {
        return view('ratings.index', [
            'ratings' => Rating::with(['film', 'user'])
                ->where('film_id', $film->id)
                ->latest()
                ->paginate(20),
            'films' => Film::orderBy('name')->get(),
            'selectedFilm' => (string) $film->id,
        ]);
    }

    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return back()->with('success', 'Оценка удалена.');
    }
}
