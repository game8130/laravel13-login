<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * 測試路由：DELETE /users/{user}（刪除使用者）
 */
class UserDestroyTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_delete_user(): void
    {
        $user = User::factory()->create();

        $this->delete("/users/{$user->id}")->assertRedirect('/login');

        $this->assertModelExists($user);
    }

    public function test_user_can_be_deleted(): void
    {
        $admin = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->from('/dashboard')
            ->delete("/users/{$user->id}")
            ->assertRedirect('/dashboard')
            ->assertSessionHas('success', '使用者刪除成功！');

        $this->assertModelMissing($user);
        $this->assertModelExists($admin);
    }

    public function test_user_cannot_delete_themselves(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from('/dashboard')
            ->delete("/users/{$admin->id}")
            ->assertRedirect('/dashboard')
            ->assertSessionHas('error', '您不能刪除目前登入中的帳號！');

        $this->assertModelExists($admin);
    }

    public function test_error_message_is_shared_as_flash_prop(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from('/dashboard')
            ->delete("/users/{$admin->id}");

        $this->get('/dashboard')
            ->assertInertia(fn (Assert $page) => $page
                ->where('flash.error', '您不能刪除目前登入中的帳號！')
                ->where('flash.success', null)
            );
    }

    public function test_deleting_missing_user_returns_404(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->delete('/users/99999')
            ->assertNotFound();
    }

    public function test_inertia_delete_request_redirects_with_303(): void
    {
        $admin = User::factory()->create();
        $user = User::factory()->create();

        // Inertia 前端送出的 DELETE 會帶 X-Inertia header，後端需回 303 讓瀏覽器改用 GET 重新載入
        $this->actingAs($admin)
            ->from('/dashboard')
            ->delete("/users/{$user->id}", [], ['X-Inertia' => 'true'])
            ->assertStatus(303)
            ->assertRedirect('/dashboard');
    }
}
