<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResetAuthRequest;
use App\Http\Requests\RegisterAuthRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public const TOKEN_NAME = 'task-manager-token';

    /**
     * Регистрация пользователя и выдача токена.
     *
     * @param RegisterAuthRequest $request
     * @return JsonResponse
     */
    public function register(RegisterAuthRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->name ?? 'API User',
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken(self::TOKEN_NAME)->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
            ]
        ], 201);
    }
    /**
     * Восстановление токена.
     *
     * @param ResetAuthRequest $request
     * @return JsonResponse
     *
     */
    public function resetToken(ResetAuthRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Удаляем старые токены
        $user->tokens()->delete();

        $token = $user->createToken(self::TOKEN_NAME)->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
            ]
        ]);
    }
}
