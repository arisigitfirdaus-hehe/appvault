<?php

namespace Tests\Feature;

use Tests\TestCase;

class VaultAuthTest extends TestCase
{
    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Buka Vault');
        $response->assertSee('name="password"', false);
        $response->assertDontSee('name="email"', false);
    }

    public function test_vault_requires_password(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_correct_password_grants_access(): void
    {
        $response = $this->post('/login', ['password' => '172824']);

        $response->assertRedirect(route('vaults.index'));
        $response->assertSessionHas('vault_authenticated', true);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $response = $this->from(route('login'))->post('/login', ['password' => '000000']);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('password');
        $response->assertSessionMissing('vault_authenticated');
    }

    public function test_logout_clears_the_session(): void
    {
        $response = $this->withSession(['vault_authenticated' => true])->post('/logout');

        $response->assertRedirect(route('login'));
        $response->assertSessionMissing('vault_authenticated');
    }
}
