<?php

namespace Tests\Feature;

use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class JwtAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_login_devolve_access_e_refresh_token(): void
    {
        $user = User::factory()->create([
            'email' => 'ana@example.com',
            'password' => 'senha-segura',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'ana@example.com',
            'password' => 'senha-segura',
        ]);

        $response->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', 'ana@example.com')
            ->assertJsonPath('refresh_expires_in', null);

        $this->assertNotEmpty($response->json('access_token'));
        $this->assertNotEmpty($response->json('refresh_token'));
    }

    public function test_credenciais_invalidas_retornam_401_sem_redirecionar(): void
    {
        User::factory()->create([
            'email' => 'ana@example.com',
            'password' => 'senha-segura',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'ana@example.com',
            'password' => 'errada',
        ]);

        $response->assertUnauthorized()
            ->assertJsonPath('code', 'invalid_credentials');

        $this->assertFalse($response->isRedirect());
    }

    public function test_token_ausente_ou_invalido_retorna_401(): void
    {
        $this->getJson('/api/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'token_invalid');

        $this->withToken('nao-e-um-jwt')
            ->getJson('/api/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'token_invalid');
    }

    public function test_access_token_expirado_retorna_401_token_expirado(): void
    {
        $user = User::factory()->create();

        $token = JWT::encode([
            'sub' => (string) $user->id,
            'iat' => time() - 120,
            'nbf' => time() - 120,
            'exp' => time() - 60,
            'token_use' => 'access',
        ], (string) config('jwt.secret'), 'HS256');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'token_expired')
            ->assertJsonPath('message', 'Token expirado.');
    }

    public function test_refresh_mantem_a_sessao_e_o_token_anterior_deixa_de_valer(): void
    {
        $user = User::factory()->create([
            'password' => 'senha-segura',
        ]);

        $login = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'senha-segura',
        ])->assertOk();

        $refresh = $this->postJson('/api/auth/refresh', [
            'refresh_token' => $login->json('refresh_token'),
        ])->assertOk();

        $this->withToken($refresh->json('access_token'))
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.id', $user->id);
    }

    public function test_rota_protegida_nao_redireciona_para_login(): void
    {
        $this->get('/api/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'token_invalid');
    }

    public function test_refresh_token_nao_expira_quando_a_vida_e_ilimitada(): void
    {
        $user = User::factory()->create([
            'password' => 'senha-segura',
        ]);

        $login = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'senha-segura',
        ])->assertOk();

        Carbon::setTestNow(now()->addYears(5));

        $this->postJson('/api/auth/refresh', [
            'refresh_token' => $login->json('refresh_token'),
        ])->assertOk()
            ->assertJsonPath('user.id', $user->id);

        Carbon::setTestNow();
    }

    public function test_reutilizar_refresh_revogado_fora_da_tolerancia_encerra_a_sessao(): void
    {
        $user = User::factory()->create([
            'password' => 'senha-segura',
        ]);

        $login = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'senha-segura',
        ])->assertOk();

        $refresh = $this->postJson('/api/auth/refresh', [
            'refresh_token' => $login->json('refresh_token'),
        ])->assertOk();

        Carbon::setTestNow(now()->addMinutes(2));

        $this->postJson('/api/auth/refresh', [
            'refresh_token' => $login->json('refresh_token'),
        ])->assertUnauthorized()
            ->assertJsonPath('code', 'token_invalid');

        $this->postJson('/api/auth/refresh', [
            'refresh_token' => $refresh->json('refresh_token'),
        ])->assertUnauthorized()
            ->assertJsonPath('code', 'token_invalid');

        Carbon::setTestNow();
    }

    public function test_logout_revoga_o_refresh_token(): void
    {
        $user = User::factory()->create([
            'password' => 'senha-segura',
        ]);

        $login = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'senha-segura',
        ])->assertOk();

        $this->postJson('/api/auth/logout', [
            'refresh_token' => $login->json('refresh_token'),
        ])->assertOk();

        $this->postJson('/api/auth/refresh', [
            'refresh_token' => $login->json('refresh_token'),
        ])->assertUnauthorized()
            ->assertJsonPath('code', 'token_invalid');
    }
}
