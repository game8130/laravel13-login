<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * 測試路由：GET /dashboard（使用者列表、搜尋、統計、分頁）
 */
class UserIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_user_sees_users_page(): void
    {
        $admin = User::factory()->create(['name' => 'Administrator']);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Users/Index')
                ->where('auth.user.id', $admin->id)
                ->where('auth.user.name', 'Administrator')
                ->has('auth.user.avatar')
                ->missing('auth.user.password')
                ->where('filters.search', '')
                ->has('users.data', 1, fn (Assert $user) => $user
                    ->where('id', $admin->id)
                    ->where('name', 'Administrator')
                    ->where('email', $admin->email)
                    ->has('avatar')
                    ->has('post')
                    ->has('followers')
                    ->has('followings')
                    ->missing('password')
                    ->missing('remember_token')
                )
                ->has('users.links')
            );
    }

    public function test_totals_are_calculated(): void
    {
        $admin = User::factory()->create(['post' => 10, 'followers' => 100, 'followings' => 1000]);
        User::factory()->create(['post' => 5, 'followers' => 50, 'followings' => 500]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertInertia(fn (Assert $page) => $page
                ->where('totals.users', 2)
                ->where('totals.post', 15)
                ->where('totals.followers', 150)
                ->where('totals.followings', 1500)
            );
    }

    public function test_users_are_paginated_by_ten(): void
    {
        $admin = User::factory()->create();
        User::factory()->count(14)->create();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertInertia(fn (Assert $page) => $page
                ->has('users.data', 10)
                ->where('users.current_page', 1)
                ->where('users.last_page', 2)
                ->where('users.total', 15)
                ->where('totals.users', 15)
            );

        $this->actingAs($admin)
            ->get('/dashboard?page=2')
            ->assertInertia(fn (Assert $page) => $page
                ->has('users.data', 5)
                ->where('users.current_page', 2)
            );
    }

    public function test_search_filters_by_name(): void
    {
        $admin = User::factory()->create(['name' => 'Administrator', 'email' => 'admin@example.com']);
        User::factory()->create(['name' => 'Alice Wang', 'email' => 'alice@example.com', 'post' => 7]);
        User::factory()->create(['name' => 'Bob Chen', 'email' => 'bob@example.com']);

        $this->actingAs($admin)
            ->get('/dashboard?search=Alice')
            ->assertInertia(fn (Assert $page) => $page
                ->where('filters.search', 'Alice')
                ->has('users.data', 1)
                ->where('users.data.0.name', 'Alice Wang')
                // 統計數字也要跟著搜尋條件
                ->where('totals.users', 1)
                ->where('totals.post', 7)
            );
    }

    public function test_search_filters_by_email(): void
    {
        $admin = User::factory()->create(['name' => 'Administrator', 'email' => 'admin@example.com']);
        User::factory()->create(['name' => 'Bob Chen', 'email' => 'bob@company.test']);

        $this->actingAs($admin)
            ->get('/dashboard?search=company.test')
            ->assertInertia(fn (Assert $page) => $page
                ->has('users.data', 1)
                ->where('users.data.0.email', 'bob@company.test')
            );
    }

    public function test_search_with_no_results_returns_zero_totals(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/dashboard?search=does-not-exist')
            ->assertInertia(fn (Assert $page) => $page
                ->has('users.data', 0)
                ->where('totals.users', 0)
                ->where('totals.post', 0)
                ->where('totals.followers', 0)
                ->where('totals.followings', 0)
            );
    }

    public function test_pagination_links_keep_search_query(): void
    {
        $admin = User::factory()->create(['name' => 'Admin']);
        User::factory()->count(12)->sequence(fn ($seq) => ['name' => 'Tester '.$seq->index])->create();

        $this->actingAs($admin)
            ->get('/dashboard?search=Tester')
            ->assertInertia(fn (Assert $page) => $page
                ->where('users.total', 12)
                ->where('users.next_page_url', fn (string $url) => str_contains($url, 'search=Tester'))
            );
    }

    public function test_avatar_falls_back_to_default_image(): void
    {
        $admin = User::factory()->create();
        $user = User::factory()->create();
        // 把 ID 改到沒有對應頭像檔案的號碼
        $user->forceFill(['id' => 9999])->save();

        $this->actingAs($admin)
            ->get('/dashboard?search='.urlencode($user->email))
            ->assertInertia(fn (Assert $page) => $page
                ->where('users.data.0.avatar', asset('assets/images/users/user-1.jpg'))
            );
    }
}
