<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * 測試路由：POST /users（新增使用者）
 */
class UserStoreTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['email' => 'admin@example.com']);
    }

    /**
     * @return array<string, string>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'secret123',
        ], $overrides);
    }

    public function test_guest_cannot_create_user(): void
    {
        auth()->logout();

        $this->post('/users', $this->validPayload())->assertRedirect('/login');

        $this->assertDatabaseMissing('users', ['email' => 'new@example.com']);
    }

    public function test_user_can_be_created(): void
    {
        $this->actingAs($this->admin)
            ->from('/dashboard')
            ->post('/users', $this->validPayload())
            ->assertRedirect('/dashboard')
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', '使用者新增成功！');

        $user = User::where('email', 'new@example.com')->firstOrFail();

        $this->assertSame('New User', $user->name);
        $this->assertSame(0, $user->post);
        $this->assertSame(0, $user->followers);
        $this->assertSame(0, $user->followings);
        // 密碼必須是雜湊後的值
        $this->assertNotSame('secret123', $user->password);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_success_message_is_shared_as_flash_prop(): void
    {
        $this->actingAs($this->admin)
            ->from('/dashboard')
            ->post('/users', $this->validPayload());

        $this->get('/dashboard')
            ->assertInertia(fn (Assert $page) => $page
                ->where('flash.success', '使用者新增成功！')
                ->where('flash.error', null)
                ->where('totals.users', 2)
            );
    }

    public function test_created_user_can_login(): void
    {
        $this->actingAs($this->admin)->post('/users', $this->validPayload());
        auth()->logout();

        $this->post('/login', ['email' => 'new@example.com', 'password' => 'secret123'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_all_fields_are_required(): void
    {
        $this->actingAs($this->admin)
            ->post('/users', [])
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_email_must_be_valid(): void
    {
        $this->actingAs($this->admin)
            ->post('/users', $this->validPayload(['email' => 'invalid-email']))
            ->assertSessionHasErrors('email');
    }

    public function test_email_must_be_unique(): void
    {
        $this->actingAs($this->admin)
            ->post('/users', $this->validPayload(['email' => 'admin@example.com']))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_password_must_be_at_least_eight_characters(): void
    {
        $this->actingAs($this->admin)
            ->post('/users', $this->validPayload(['password' => 'short']))
            ->assertSessionHasErrors('password');
    }

    public function test_name_cannot_exceed_255_characters(): void
    {
        $this->actingAs($this->admin)
            ->post('/users', $this->validPayload(['name' => str_repeat('a', 256)]))
            ->assertSessionHasErrors('name');
    }
}
