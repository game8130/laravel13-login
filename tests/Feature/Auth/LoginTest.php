<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * 測試路由：
 *  GET  /        顯示登入頁
 *  GET  /login   顯示登入頁
 *  POST /login   登入
 *  POST /logout  登出
 */
class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_url_renders_login_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Auth/Login')
                ->where('auth.user', null)
            );
    }

    public function test_login_page_renders_vue_component(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Auth/Login'));
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create(['email' => 'test@example.com']);

        $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_redirects_to_intended_url(): void
    {
        User::factory()->create(['email' => 'test@example.com']);

        // 未登入時先造訪受保護頁面，會被導向登入頁並記下 intended URL
        $this->get('/dashboard?search=abc')->assertRedirect('/login');

        $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ])->assertRedirect('/dashboard?search=abc');
    }

    public function test_remember_me_sets_remember_token(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'remember_token' => null,
        ]);

        $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
            'remember' => true,
        ])->assertRedirect('/dashboard');

        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        User::factory()->create(['email' => 'test@example.com']);

        $this->from('/login')
            ->post('/login', [
                'email' => 'test@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => '登入失敗，帳號或密碼錯誤。']);

        $this->assertGuest();
    }

    public function test_user_cannot_login_with_unknown_email(): void
    {
        $this->from('/login')
            ->post('/login', [
                'email' => 'nobody@example.com',
                'password' => 'password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_requires_email_and_password(): void
    {
        $this->post('/login', [])
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_login_requires_valid_email_format(): void
    {
        $this->post('/login', [
            'email' => 'not-an-email',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
    }

    public function test_validation_errors_are_shared_with_inertia_page(): void
    {
        $this->from('/login')->post('/login', []);

        $this->get('/login')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Auth/Login')
                ->has('errors.email')
                ->has('errors.password')
            );
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_guest_can_call_logout_safely(): void
    {
        $this->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }
}
