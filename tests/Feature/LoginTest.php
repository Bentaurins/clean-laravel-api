<?php

namespace Tests\Feature;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Tests\TestCase;

final class LoginTest extends TestCase
{
    private const SECRET =
        'chave-jwt-exclusiva-para-testes-laravel-2026';

    protected function setUp(): void
    {
        parent::setUp();

        config(['jwt.secret' => self::SECRET]);

        $database = (new User())
            ->getConnection()
            ->getDatabaseName();

        if ($database !== 'clean_laravel_api_test') {
            throw new \RuntimeException(
                'Operacao permitida apenas no banco de testes.'
            );
        }
    }

    public function testLoginSemEmail(): void
    {
        $response = $this->postJson('/api/login', [
            'password' => '123456',
        ]);

        $response->assertStatus(400);

        $response->assertExactJson([
            'error' => 'MissingParamError: email',
        ]);
    }

    public function testLoginComEmailInvalido(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'emailinvalido',
            'password' => '123456',
        ]);

        $response->assertStatus(400);

        $response->assertExactJson([
            'error' => 'InvalidParamError: email',
        ]);
    }

    public function testLoginSemSenha(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'teste@exemplo.com',
        ]);

        $response->assertStatus(400);

        $response->assertExactJson([
            'error' => 'MissingParamError: password',
        ]);
    }

    public function testLoginComUsuarioNaoCadastrado(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'naocadastrado-integracao@exemplo.com',
            'password' => '123456',
        ]);

        $response->assertStatus(401);

        $response->assertExactJson([
            'error' => 'Unauthorized',
        ]);
    }

    public function testLoginComSenhaIncorreta(): void
    {
        $email = 'senha-incorreta-'
            . bin2hex(random_bytes(8))
            . '@example.com';

        $user = User::create([
            'name' => 'Usuario Teste',
            'email' => $email,
            'password' => password_hash(
                '123456',
                PASSWORD_BCRYPT
            ),
        ]);

        try {
            $response = $this->postJson('/api/login', [
                'email' => $email,
                'password' => 'senhaerrada',
            ]);

            $response->assertStatus(401);

            $response->assertExactJson([
                'error' => 'Unauthorized',
            ]);

            $user->refresh();

            $this->assertNull($user->accessToken);
        } finally {
            $user->delete();
        }
    }

    public function testLoginComCredenciaisValidas(): void
    {
        $email = 'login-valido-'
            . bin2hex(random_bytes(8))
            . '@example.com';

        $user = User::create([
            'name' => 'Usuario Teste',
            'email' => $email,
            'password' => password_hash(
                '123456',
                PASSWORD_BCRYPT
            ),
        ]);

        try {
            $response = $this->postJson('/api/login', [
                'email' => $email,
                'password' => '123456',
            ]);

            $response->assertStatus(200);

            $data = $response->json();

            $this->assertIsArray($data);
            $this->assertArrayHasKey('accessToken', $data);
            $this->assertNotEmpty($data['accessToken']);

            $token = $data['accessToken'];

            $decoded = JWT::decode(
                $token,
                new Key(self::SECRET, 'HS256')
            );

            $this->assertSame(
                (string) $user->getId(),
                $decoded->_id
            );

            $user->refresh();

            $this->assertSame(
                $token,
                $user->accessToken
            );
        } finally {
            $user->delete();
        }
    }
}
