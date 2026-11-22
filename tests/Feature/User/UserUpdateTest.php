<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * 測試路由：PUT /users/{user}（更新使用者）
 */
class UserUpdateTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['email' => 'admin@example.com']);
        $this->user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'post' => 1,
            'followers' => 2,
            'followings' => 3,
        ]);
    }

    public function test_guest_cannot_update_user(): void
    {
        auth()->logout();

        $this->put("/users/{$this->user->id}", [
            'name' => 'Hacked',
            'email' => 'old@example.com',
        ])->assertRedirect('/login');

        $this->assertSame('Old Name', $this->user->fresh()->name);
    }

    public function test_user_can_be_updated(): void
    {
        $this->actingAs($this->admin)
            ->from('/dashboard')
            ->put("/users/{$this->user->id}", [
                'name' => 'New Name',
                'email' => 'new@example.com',
                'post' => 10,
                'followers' => 20,
                'followings' => 30,
            ])
            ->assertRedirect('/dashboard')
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', '使用者資料更新成功！');

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'name' => 'New Name',
            'email' => 'new@example.com',
            'post' => 10,
            'followers' => 20,
            'followings' => 30,
        ]);
    }

    public function test_password_is_unchanged_when_left_empty(): void
    {
        $originalHash = $this->user->password;

        $this->actingAs($this->admin)
            ->put("/users/{$this->user->id}", [
                'name' => 'Old Name',
                'email' => 'old@example.com',
                'password' => '',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame($originalHash, $this->user->fresh()->password);
    }

    public function test_password_is_hashed_when_provided(): void
    {
        $this->actingAs($this->admin)
            ->put("/users/{$this->user->id}", [
                'name' => 'Old Name',
                'email' => 'old@example.com',
                'password' => 'brand-new-pass',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('brand-new-pass', $this->user->fresh()->password));
    }

    public function test_counter_fields_are_optional(): void
    {
        // 修正前：沒有傳 post / followers / followings 會發生 Undefined array key 錯誤
        $this->actingAs($this->admin)
            ->put("/users/{$this->user->id}", [
                'name' => 'Only Name Changed',
                'email' => 'old@example.com',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $fresh = $this->user->fresh();
        $this->assertSame('Only Name Changed', $fresh->name);
        $this->assertSame(1, $fresh->post);
        $this->assertSame(2, $fresh->followers);
        $this->assertSame(3, $fresh->followings);
    }

    public function test_user_can_keep_own_email(): void
    {
        $this->actingAs($this->admin)
            ->put("/users/{$this->user->id}", [
                'name' => 'Renamed',
                'email' => 'old@example.com',
            ])
            ->assertSessionHasNoErrors();
    }

    public function test_email_must_be_unique_among_other_users(): void
    {
        $this->actingAs($this->admin)
            ->put("/users/{$this->user->id}", [
                'name' => 'Old Name',
                'email' => 'admin@example.com',
            ])
            ->assertSessionHasErrors('email');

        $this->assertSame('old@example.com', $this->user->fresh()->email);
    }

    public function test_name_and_email_are_required(): void
    {
        $this->actingAs($this->admin)
            ->put("/users/{$this->user->id}", [])
            ->assertSessionHasErrors(['name', 'email']);
    }

    public function test_password_must_be_at_least_eight_characters(): void
    {
        $this->actingAs($this->admin)
            ->put("/users/{$this->user->id}", [
                'name' => 'Old Name',
                'email' => 'old@example.com',
                'password' => 'short',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_counter_fields_must_be_non_negative_integers(): void
    {
        $this->actingAs($this->admin)
            ->put("/users/{$this->user->id}", [
                'name' => 'Old Name',
                'email' => 'old@example.com',
                'post' => 'abc',
                'followers' => -1,
                'followings' => 1.5,
            ])
            ->assertSessionHasErrors(['post', 'followers', 'followings']);

        $this->assertSame(1, $this->user->fresh()->post);
    }

    public function test_updating_missing_user_returns_404(): void
    {
        $this->actingAs($this->admin)
            ->put('/users/99999', [
                'name' => 'Nobody',
                'email' => 'nobody@example.com',
            ])
            ->assertNotFound();
    }
}
