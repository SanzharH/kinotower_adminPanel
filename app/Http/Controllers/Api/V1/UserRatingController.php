<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\RatingResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserRatingController extends Controller
{
    public function store(Request $request, int $userId): JsonResponse
    {
        $user = $request->user();

        if ($user->id !== $userId) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $data = $request->validate([
            'film_id' => ['required', 'integer', 'exists:films,id'],
            'ball' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $exists = $user->ratings()
            ->where('film_id', $data['film_id'])
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Score exist',
            ], 401);
        }

        $rating = $user->ratings()->create($data);
        $rating->load('film:id,name');

        return response()->json((new RatingResource($rating))->resolve(), 201);
    }

    public function index(Request $request, int $userId): JsonResponse
    {
        $user = $this->getOwnUser($request, $userId);

        if (! $user instanceof User) {
            return $user;
        }

        $ratings = $user->ratings()
            ->with('film:id,name')
            ->latest('created_at')
            ->get();

        return response()->json(['ratings' => RatingResource::collection($ratings)]);
    }

    public function destroy(Request $request, int $userId, int $id): JsonResponse
    {
        $user = $this->getOwnUser($request, $userId);

        if (! $user instanceof User) {
            return $user;
        }

        $rating = $user->ratings()->find($id);

        if (! $rating) {
            return response()->json(['message' => 'Rating not found'], 404);
        }

        $rating->delete();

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
