<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\SignInRequest;
use App\Http\Resources\Api\V1\AuthTokenResource;
use App\Http\Resources\Api\V1\StatusResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function signup(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'string', 'email', 'min:4', 'max:50', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:65536'],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', 'exists:genders,id'],
        ]);

        $user = User::create($data);
        $token = $user->createToken('kinotower-api')->plainTextToken;

        return response()->json(
            (new AuthTokenResource(['user' => $user, 'token' => $token]))->resolve(),
            201,
        );
    }

    public function signin(SignInRequest $request): JsonResponse
    {
        $credentials = $request->validated();
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ], 401);
        }

        $token = $user->createToken('kinotower-api')->plainTextToken;

        return response()->json((new AuthTokenResource(['user' => $user, 'token' => $token]))->resolve());
    }

    public function signout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json((new StatusResource(['status' => 'success']))->resolve());
    }
}
