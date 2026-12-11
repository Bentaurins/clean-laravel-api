<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginPageTest extends TestCase
{
    public function test_pagina_de_login_carrega_corretamente(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);

        $response->assertViewIs('login');

        $response->assertSee('type="email"', false);

        $response->assertSee('type="password"', false);
    }
}
