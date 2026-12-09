<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CatalogController extends Controller
{
    public function films(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'size' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'sortBy' => ['sometimes', Rule::in(['name', 'year', 'rating'])],
            'sortDir' => ['sometimes', Rule::in(['asc', 'desc'])],
            'category' => ['sometimes', 'integer', 'min:0'],
            'country' => ['sometimes', 'integer', 'min:0'],
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $page = $filters['page'] ?? 1;
        $size = $filters['size'] ?? 10;
        $sortBy = $filters['sortBy'] ?? 'name';
        $sortDir = $filters['sortDir'] ?? 'asc';

        $query = Film::query()
            ->with(['country:id,name', 'categories:id,name'])
            ->withAvg('ratings', 'ball')
            ->withCount('reviews');

        if (($filters['country'] ?? 0) > 0) {
            $query->where('country_id', $filters['country']);
        }

        if (($filters['category'] ?? 0) > 0) {
            $query->whereHas('categories', function ($categories) use ($filters) {
                $categories->where('categories.id', $filters['category']);
            });
        }

        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%'.$filters['search'].'%');
        }

        $total = (clone $query)->count();

        if ($sortBy === 'rating') {
            $query->orderBy('ratings_avg_ball', $sortDir);
        } elseif ($sortBy === 'year') {
            $query->orderBy('year_of_issue', $sortDir);
        } else {
            $query->orderBy('name', $sortDir);
        }

        $films = $query->forPage($page, $size)->get();

        return response()->json([
            'page' => $page,
            'size' => $films->count(),
            'total' => $total,
            'films' => $films->map(fn (Film $film) => $this->filmData($film))->values(),
        ]);
    }

    public function film(int $id): JsonResponse
    {
        $film = Film::with(['country:id,name', 'categories:id,name'])
            ->withAvg('ratings', 'ball')
            ->withCount('reviews')
            ->find($id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json($this->filmData($film));
    }

    public function categories(): JsonResponse
    {
        $categories = Category::with('parent')
            ->withCount('films')
            ->orderBy('id')
            ->get()
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'parentCategory' => $category->parent
                    ? [
                        'id' => $category->parent->id,
                        'name' => $category->parent->name,
                    ]
                    : null,
                'filmCount' => $category->films_count,
            ]);

        return response()->json(['categories' => $categories]);
    }

    public function countries(): JsonResponse
    {
        $countries = Country::withCount('films')
            ->orderBy('id')
            ->get()
            ->map(fn (Country $country) => [
                'id' => $country->id,
                'name' => $country->name,
                'filmCount' => $country->films_count,
            ]);

        return response()->json(['countries' => $countries]);
    }

    public function genders(): JsonResponse
    {
        return response()->json([
            'genders' => Gender::orderBy('id')
                ->get(['id', 'name']),
        ]);
    }

    public function filmReviews(int $filmId): JsonResponse
    {
        $film = Film::find($filmId);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $reviews = Review::with('user:id,fio')
            ->where('film_id', $film->id)
            ->where('is_approved', true)
            ->latest('created_at')
            ->get()
            ->map(fn (Review $review) => [
                'id' => $review->id,
                'user' => [
                    'id' => $review->user->id,
                    'fio' => $review->user->fio,
                ],
                'message' => $review->message,
                'created_at' => $review->created_at?->toISOString(),
            ]);

        return response()->json(['reviews' => $reviews]);
    }

    private function filmData(Film $film): array
    {
        return [
            'id' => $film->id,
            'name' => $film->name,
            'duration' => $film->duration,
            'year_of_issue' => (int) $film->year_of_issue,
            'age' => $film->age,
            'link_img' => $film->link_img,
            'link_kinopoisk' => $film->link_kinopoisk,
            'link_video' => $film->link_video,
            'created_at' => $film->created_at?->toISOString(),
            'country' => [
                'id' => $film->country->id,
                'name' => $film->country->name,
            ],
            'categories' => $film->categories
                ->map(fn (Category $category) => [
                    'id' => $category->id,
                    'name' => $category->name,
                ])
                ->values(),
            'ratingAvg' => $film->ratings_avg_ball === null
                ? null
                : round((float) $film->ratings_avg_ball, 2),
            'reviewCount' => $film->reviews_count,
        ];
    }
}