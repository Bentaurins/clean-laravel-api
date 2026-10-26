<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class LoginTest extends TestCase
{
    // Limpeza automática do usuário de teste.
    protected function tearDown(): void
    {
        $database = (new User)
            ->getConnection()
            ->getDatabaseName();

        // Impede a exclusão de dados fora do banco de testes.
        if ($database !== 'clean_laravel_api_test') {
            throw new \RuntimeException(
                'Segurança: tentativa de limpeza fora do banco de testes.'
            );
        }

        User::where('email', 'teste@exemplo.com')->delete();

        parent::tearDown();
    }

    // Teste 1: verifica se o banco de testes está correto.
    public function test_verificar_banco_de_testes(): void
    {
        $database = (new User)
            ->getConnection()
            ->getDatabaseName();

        $this->assertSame('clean_laravel_api_test', $database);
    }

    // Teste 2: verifica se o e-mail é obrigatório.
    public function test_login_sem_email_retorna_erro_400(): void
    {
        $response = $this->postJson('/api/login', [
            'password' => '123456',
        ]);

        $response->assertStatus(400);

        $response->assertJson([
            'error' => 'MissingParamError: email',
        ]);
    }

    // Teste 3: verifica se a API rejeita um e-mail inválido.
    public function test_login_com_email_invalido_retorna_erro_400(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'emailerrado',
            'password' => '123456',
        ]);

        $response->assertStatus(400);

        $response->assertJson([
            'error' => 'InvalidParamError: email',
        ]);
    }

    // Teste 4: verifica se a senha é obrigatória.
    public function test_login_sem_senha_retorna_erro_400(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'teste@exemplo.com',
        ]);

        $response->assertStatus(400);

        $response->assertJson([
            'error' => 'MissingParamError: password',
        ]);
    }

    // Teste 5: verifica se uma senha incorreta retorna HTTP 401.
    public function test_login_com_senha_incorreta_retorna_erro_401(): void
    {
        User::updateOrCreate(
            ['email' => 'teste@exemplo.com'],
            [
                'name' => 'Usuario Teste',
                'password' => bcrypt('123456'),
            ]
        );

        $response = $this->postJson('/api/login', [
            'email' => 'teste@exemplo.com',
            'password' => 'senhaerrada',
        ]);

        $response->assertStatus(401);

        $response->assertJson([
            'error' => 'Unauthorized',
        ]);
    }

    // Teste 6: verifica o login bem-sucedido e a geração do JWT.
    public function test_login_com_sucesso_retorna_token_jwt(): void
    {
        User::updateOrCreate(
            ['email' => 'teste@exemplo.com'],
            [
                'name' => 'Usuario Teste',
                'password' => bcrypt('123456'),
            ]
        );

        $response = $this->postJson('/api/login', [
            'email' => 'teste@exemplo.com',
            'password' => '123456',
        ]);

        // Verifica se a API retorna HTTP 200.
        $response->assertStatus(200);

        // Verifica se a resposta contém o accessToken.
        $response->assertJsonStructure([
            'accessToken',
        ]);

        $token = $response->json('accessToken');

        // Verifica se o JWT possui três partes.
        $this->assertCount(3, explode('.', $token));

        // Busca o usuário no MongoDB.
        $user = User::where(
            'email',
            'teste@exemplo.com'
        )->first();

        // Verifica se o token foi salvo corretamente no MongoDB.
        $this->assertEquals($token, $user->accessToken);
    }


    
    public function test_login_com_usuario_nao_cadastrado_retorna_erro_401(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'usuario.inexistente@exemplo.com',
            'password' => '123456',
        ]);

        $response->assertStatus(401);

        $response->assertJson([
            'error' => 'Unauthorized',
        ]);
    }

}
