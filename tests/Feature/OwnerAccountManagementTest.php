<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OwnerAccountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_and_reset_an_owner_account(): void
    {
        $owner = $this->createOwner('primary');
        $this->actingAsOwner($owner);

        $this->post(route('owner.accounts.store'), [
            'username' => 'backup-owner',
            'password' => 'A-long-owner-password',
            'password_confirmation' => 'A-long-owner-password',
        ])->assertRedirect(route('owner.accounts.index'));

        $backupOwner = Owner::where('username', 'backup-owner')->firstOrFail();
        $this->assertTrue(Hash::check('A-long-owner-password', $backupOwner->password));

        $this->put(route('owner.accounts.update', $backupOwner), [
            'username' => 'backup-owner',
            'password' => 'A-new-owner-password',
            'password_confirmation' => 'A-new-owner-password',
        ])->assertRedirect(route('owner.accounts.index'));

        $backupOwner->refresh();
        $this->assertTrue(Hash::check('A-new-owner-password', $backupOwner->password));

        $this->patch(route('owner.accounts.status', $backupOwner))
            ->assertRedirect(route('owner.accounts.index'));
        $this->delete(route('owner.accounts.destroy', $backupOwner))
            ->assertRedirect(route('owner.accounts.index'));
        $this->assertDatabaseMissing('owners', ['id' => $backupOwner->id]);
    }

    public function test_regular_users_cannot_manage_owner_accounts_and_last_owner_is_protected(): void
    {
        $owner = $this->createOwner('primary');
        $user = User::create([
            'name' => 'مدیر سیستم',
            'email' => 'admin@example.test',
            'password' => Hash::make('A-long-password-123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('owner.accounts.index'))
            ->assertRedirect(route('owner.login'));

        $this->actingAsOwner($owner);
        $this->patch(route('owner.accounts.status', $owner))
            ->assertSessionHasErrors('account');
        $this->delete(route('owner.accounts.destroy', $owner))->assertForbidden();
        $this->assertDatabaseHas('owners', ['id' => $owner->id, 'is_active' => true]);
    }

    public function test_inactive_owner_cannot_sign_in(): void
    {
        $this->createOwner('disabled-owner', false);

        $this->post(route('owner.login.submit'), [
            'username' => 'disabled-owner',
            'password' => 'A-long-owner-password',
        ])->assertSessionHasErrors('username');
    }

    public function test_owner_session_without_password_marker_must_reauthenticate(): void
    {
        $owner = $this->createOwner('primary');

        $this->actingAs($owner, 'owner')
            ->get(route('owner.dashboard'))
            ->assertRedirect(route('owner.login'));

        $this->assertGuest('owner');
    }

    public function test_password_change_invalidates_an_existing_owner_session(): void
    {
        $owner = $this->createOwner('primary');
        $this->post(route('owner.login.submit'), [
            'username' => 'primary',
            'password' => 'A-long-owner-password',
        ])->assertRedirect(route('owner.dashboard'));

        $owner->update(['password' => Hash::make('A-new-owner-password')]);
        Auth::forgetGuards();

        $this->get(route('owner.dashboard'))
            ->assertRedirect(route('owner.login'));

        $this->assertGuest('owner');
    }

    private function actingAsOwner(Owner $owner): void
    {
        $this->actingAs($owner, 'owner')
            ->withSession(['account_password_hash_owner' => $owner->getAuthPassword()]);
    }

    private function createOwner(string $username, bool $active = true): Owner
    {
        return Owner::create([
            'username' => $username,
            'password' => Hash::make('A-long-owner-password'),
            'is_active' => $active,
        ]);
    }
}
