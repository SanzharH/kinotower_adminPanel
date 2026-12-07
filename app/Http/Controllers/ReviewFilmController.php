<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewFilmController extends Controller
{
    public function index(Request $request): View
    {
        $query = Review::with(['film', 'user'])->latest();

        if ($request->filled('film_id')) {
            $query->where('film_id', $request->integer('film_id'));
        }

        return view('reviews.index', [
            'reviews' => $query->paginate(20)->withQueryString(),
            'films' => Film::orderBy('name')->get(),
            'selectedFilm' => $request->input('film_id'),
        ]);
    }

    public function byFilm(Film $film): View
    {
        return view('reviews.index', [
            'reviews' => Review::with(['film', 'user'])
                ->where('film_id', $film->id)
                ->latest()
                ->paginate(20),
            'films' => Film::orderBy('name')->get(),
            'selectedFilm' => (string) $film->id,
        ]);
    }

    public function approved(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => true]);

        return back()->with('success', 'Отзыв одобрен.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён.');
    }
}
