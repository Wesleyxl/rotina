<?php

namespace App\Services;

use App\Exceptions\TokenExpiredException;
use App\Exceptions\TokenInvalidException;
use App\Models\RefreshToken;
use App\Models\User;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class JwtService
{
    /**
     * @return array{access_token: string, refresh_token: string, expires_in: int, refresh_expires_in: int|null}
     */
    public function issueTokenPair(User $user, ?Request $request = null): array
    {
        return [
            'access_token' => $this->issueAccessToken($user),
            'refresh_token' => $this->issueRefreshToken($user, $request),
            'expires_in' => $this->accessTtlSeconds(),
            'refresh_expires_in' => $this->refreshTtlSeconds(),
        ];
    }

    public function issueAccessToken(User $user): string
    {
        $now = time();

        return JWT::encode([
            'iss' => config('app.url'),
            'sub' => (string) $user->id,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $this->accessTtlSeconds(),
            'token_use' => 'access',
            'jti' => (string) Str::uuid(),
        ], $this->secret(), (string) config('jwt.algo', 'HS256'));
    }

    public function issueRefreshToken(User $user, ?Request $request = null): string
    {
        $plain = Str::random(64);

        RefreshToken::query()->create([
            'user_id' => $user->id,
            'token_hash' => $this->hash($plain),
            'expires_at' => $this->refreshExpiresAt(),
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);

        return $plain;
    }

    /**
     * Troca um refresh token por um par novo.
     * O token anterior é invalidado. Uma reutilização fora da janela de tolerância
     * derruba os refresh tokens daquele usuário.
     *
     * @return array{user: User, access_token: string, refresh_token: string, expires_in: int, refresh_expires_in: int|null}
     */
    public function rotateRefreshToken(string $plain, ?Request $request = null): array
    {
        $record = RefreshToken::query()->where('token_hash', $this->hash($plain))->first();

        if ($record === null) {
            throw new TokenInvalidException;
        }

        $user = $record->user;

        if ($user === null) {
            throw new TokenInvalidException;
        }

        if ($record->revoked_at !== null) {
            $grace = (int) config('jwt.refresh_reuse_grace', 60);
            $insideGrace = $record->revoked_at->gte(now()->subSeconds($grace));
            $hasActiveSuccessor = RefreshToken::query()
                ->where('user_id', $user->id)
                ->where('id', '>', $record->id)
                ->whereNull('revoked_at')
                ->exists();

            if ($hasActiveSuccessor && ! $insideGrace) {
                $this->revokeAllForUser($user->id);
            }

            if (! $hasActiveSuccessor || ! $insideGrace) {
                throw new TokenInvalidException;
            }
        } elseif ($record->isExpired()) {
            throw new TokenExpiredException;
        } else {
            $record->forceFill(['revoked_at' => now()])->save();
        }

        $pair = $this->issueTokenPair($user, $request);

        return ['user' => $user, ...$pair];
    }

    public function revokeRefreshToken(string $plain): bool
    {
        $record = RefreshToken::query()->where('token_hash', $this->hash($plain))->first();

        if ($record === null || $record->revoked_at !== null) {
            return false;
        }

        $record->forceFill(['revoked_at' => now()])->save();

        return true;
    }

    public function revokeAllForUser(int $userId): void
    {
        RefreshToken::query()
            ->where('user_id', $userId)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);
    }

    /**
     * @return array<string, mixed>
     */
    public function decodeAccessToken(string $token, bool $allowExpired = false): array
    {
        JWT::$leeway = (int) config('jwt.leeway', 0);

        try {
            $payload = JWT::decode($token, new Key($this->secret(), (string) config('jwt.algo', 'HS256')));
        } catch (ExpiredException $exception) {
            if (! $allowExpired) {
                throw new TokenExpiredException;
            }

            $payload = $exception->getPayload();
        } catch (Throwable) {
            throw new TokenInvalidException;
        }

        $claims = (array) $payload;

        if (($claims['token_use'] ?? null) !== 'access' || ! isset($claims['sub']) || $claims['sub'] === '') {
            throw new TokenInvalidException;
        }

        return $claims;
    }

    public function accessTtlSeconds(): int
    {
        return max(1, (int) config('jwt.access_ttl', 15)) * 60;
    }

    public function refreshTtlSeconds(): ?int
    {
        $minutes = (int) config('jwt.refresh_ttl', 0);

        if ($minutes <= 0) {
            return null;
        }

        return $minutes * 60;
    }

    private function refreshExpiresAt(): ?Carbon
    {
        $seconds = $this->refreshTtlSeconds();

        if ($seconds === null) {
            return null;
        }

        return now()->addSeconds($seconds);
    }

    private function hash(string $plain): string
    {
        return hash('sha256', $plain);
    }

    private function secret(): string
    {
        $secret = (string) config('jwt.secret');

        if ($secret === '') {
            throw new RuntimeException('JWT_SECRET não configurado.');
        }

        return $secret;
    }
}
