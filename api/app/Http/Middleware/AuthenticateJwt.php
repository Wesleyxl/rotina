<?php

namespace App\Http\Middleware;

use App\Exceptions\TokenExpiredException;
use App\Exceptions\TokenInvalidException;
use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateJwt
{
    public function __construct(private readonly JwtService $jwt) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if ($token === null || $token === '') {
            return $this->deny('Token inválido.', 'token_invalid');
        }

        try {
            $claims = $this->jwt->decodeAccessToken($token);
        } catch (TokenExpiredException) {
            return $this->deny('Token expirado.', 'token_expired');
        } catch (TokenInvalidException) {
            return $this->deny('Token inválido.', 'token_invalid');
        }

        $user = User::query()->find($claims['sub']);

        if ($user === null) {
            return $this->deny('Token inválido.', 'token_invalid');
        }

        Auth::setUser($user);

        return $next($request);
    }

    private function deny(string $message, string $code): Response
    {
        return response()->json([
            'message' => $message,
            'code' => $code,
        ], 401);
    }
}
