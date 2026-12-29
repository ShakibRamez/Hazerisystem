<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserAccountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_deactivate_a_user_account(): void
    {
        $admin = $this->createUser('admin', 'admin@example.test');
        $this->actingAs($admin);

        $this->post(route('user-accounts.store'), [
            'name' => 'مسئول',
            'email' => 'manager@example.test',
            'role' => 'manager',
            'password' => 'A-long-password-123',
            'password_confirmation' => 'A-long-password-123',
        ])->assertRedirect(route('user-accounts.index'));

        $manager = User::where('email', 'manager@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('A-long-password-123', $manager->password));

        $this->put(route('user-accounts.update', $manager), [
            'name' => 'مسئول ویرایش‌شده',
            'email' => 'manager@example.test',
            'role' => 'manager',
            'password' => 'A-new-password-456',
            'password_confirmation' => 'A-new-password-456',
        ])->assertRedirect(route('user-accounts.index'));

        $manager->refresh();
        $this->assertSame('مسئول ویرایش‌شده', $manager->name);
        $this->assertTrue(Hash::check('A-new-password-456', $manager->password));

        $this->patch(route('user-accounts.status', $manager))
            ->assertRedirect(route('user-accounts.index'));
        $this->assertDatabaseHas('users', ['id' => $manager->id, 'is_active' => false]);

        $this->delete(route('user-accounts.destroy', $manager))
            ->assertRedirect(route('user-accounts.index'));
        $this->assertDatabaseMissing('users', ['id' => $manager->id]);
    }

    public function test_manager_cannot_manage_accounts_and_last_admin_cannot_be_removed_or_demoted(): void
    {
        $admin = $this->createUser('admin', 'admin@example.test');
        $manager = $this->createUser('manager', 'manager@example.test');

        $this->actingAs($manager)
            ->get(route('user-accounts.index'))
            ->assertForbidden();

        $this->flushSession();
        $this->actingAs($admin)
            ->patch(route('user-accounts.status', $admin))
            ->assertSessionHasErrors('account');

        $this->put(route('user-accounts.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'manager',
        ])->assertSessionHasErrors('role');

        $this->delete(route('user-accounts.destroy', $admin))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin', 'is_active' => true]);
    }

    public function test_inactive_users_cannot_sign_in(): void
    {
        $this->createUser('manager', 'inactive@example.test', false);

        $this->post(route('login.submit'), [
            'email' => 'inactive@example.test',
            'password' => 'A-long-password-123',
        ])->assertSessionHasErrors('email');
    }

    private function createUser(string $role, string $email, bool $active = true): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $email,
            'password' => Hash::make('A-long-password-123'),
            'role' => $role,
            'is_active' => $active,
        ]);
    }
}
