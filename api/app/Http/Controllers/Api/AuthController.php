<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\TokenExpiredException;
use App\Exceptions\TokenInvalidException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RefreshTokenRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request, JwtService $jwt): JsonResponse
    {
        $user = User::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'password' => $request->string('password')->toString(),
        ]);

        return $this->tokenResponse($user, $jwt->issueTokenPair($user, $request), 201);
    }

    public function login(LoginRequest $request, JwtService $jwt): JsonResponse
    {
        $user = User::query()->where('email', $request->string('email')->toString())->first();

        if ($user === null || ! Hash::check($request->string('password')->toString(), $user->password)) {
            return response()->json([
                'message' => 'Credenciais inválidas.',
                'code' => 'invalid_credentials',
            ], 401);
        }

        return $this->tokenResponse($user, $jwt->issueTokenPair($user, $request));
    }

    public function refresh(RefreshTokenRequest $request, JwtService $jwt): JsonResponse
    {
        try {
            $rotated = $jwt->rotateRefreshToken($request->string('refresh_token')->toString(), $request);
        } catch (TokenExpiredException) {
            return response()->json([
                'message' => 'Token expirado.',
                'code' => 'token_expired',
            ], 401);
        } catch (TokenInvalidException) {
            return response()->json([
                'message' => 'Token inválido.',
                'code' => 'token_invalid',
            ], 401);
        }

        return $this->tokenResponse($rotated['user'], $rotated);
    }

    public function logout(Request $request, JwtService $jwt): JsonResponse
    {
        $refreshToken = $request->input('refresh_token');

        if (is_string($refreshToken) && $refreshToken !== '') {
            if (! $jwt->revokeRefreshToken($refreshToken)) {
                return response()->json([
                    'message' => 'Token inválido.',
                    'code' => 'token_invalid',
                ], 401);
            }

            return response()->json([
                'message' => 'Sessão encerrada.',
            ]);
        }

        $bearer = $request->bearerToken();

        if ($bearer === null || $bearer === '') {
            return response()->json([
                'message' => 'Token inválido.',
                'code' => 'token_invalid',
            ], 401);
        }

        try {
            $claims = $jwt->decodeAccessToken($bearer, allowExpired: true);
        } catch (TokenInvalidException) {
            return response()->json([
                'message' => 'Token inválido.',
                'code' => 'token_invalid',
            ], 401);
        }

        $jwt->revokeAllForUser((int) $claims['sub']);

        return response()->json([
            'message' => 'Sessão encerrada.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json([
            'user' => $this->userPayload($user),
        ]);
    }

    /**
     * @param  array{access_token: string, refresh_token: string, expires_in: int, refresh_expires_in: int|null}  $tokens
     */
    private function tokenResponse(User $user, array $tokens, int $status = 200): JsonResponse
    {
        return response()->json([
            'token_type' => 'Bearer',
            'access_token' => $tokens['access_token'],
            'expires_in' => $tokens['expires_in'],
            'refresh_token' => $tokens['refresh_token'],
            'refresh_expires_in' => $tokens['refresh_expires_in'],
            'user' => $this->userPayload($user),
        ], $status);
    }

    /**
     * @return array{id: int, name: string, email: string}
     */
    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ];
    }
}
