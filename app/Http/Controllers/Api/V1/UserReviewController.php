<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserReviewController extends Controller
{
    public function store(Request $request, int $userId): JsonResponse
    {
        $user = $request->user();

        if ($user->id !== $userId) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $data = $request->validate([
            'film_id' => ['required', 'integer', 'exists:films,id'],
            'message' => ['required', 'string', 'min:4', 'max:1024'],
        ]);

        $review = $user->reviews()->create([
            'film_id' => $data['film_id'],
            'message' => $data['message'],
            'is_approved' => false,
        ]);

        $review->load('film:id,name');

        return response()->json([
            'id' => $review->id,
            'film' => [
                'id' => $review->film->id,
                'name' => $review->film->name,
            ],
            'message' => $review->message,
            'is_approved' => 0,
            'created_at' => $review->created_at?->toISOString(),
        ], 201);
    }

    public function index(Request $request, int $userId): JsonResponse
    {
        $user = $this->getOwnUser($request, $userId);

        if (! $user instanceof User) {
            return $user;
        }

        $reviews = $user->reviews()
            ->with('film:id,name')
            ->latest('created_at')
            ->get()
            ->map(fn (Review $review) => [
                'id' => $review->id,
                'film' => [
                    'id' => $review->film->id,
                    'name' => $review->film->name,
                ],
                'message' => $review->message,
                'is_approved' => (int) $review->is_approved,
                'created_at' => $review->created_at?->toISOString(),
            ]);

        return response()->json(['reviews' => $reviews]);
    }

    public function destroy(Request $request, int $userId, int $id): JsonResponse
    {
        $user = $this->getOwnUser($request, $userId);

        if (! $user instanceof User) {
            return $user;
        }

        $review = $user->reviews()->find($id);

        if (! $review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        $review->delete();

        return response()->json(null, 204);
    }

    private function getOwnUser(Request $request, int $userId): User|JsonResponse
    {
        $user = $request->user();

        if ($user->id !== $userId) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return $user;
    }
}