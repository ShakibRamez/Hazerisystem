<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LocalePreferenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_preference_sets_left_to_right_document_direction(): void
    {
        $this->actingAs($this->createUser())
            ->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('bootstrap.min.css', false)
            ->assertSee('translations.js', false);
    }

    public function test_persian_and_pashto_preferences_set_right_to_left_direction(): void
    {
        $this->actingAs($this->createUser())
            ->post(route('locale.update'), ['locale' => 'ps'])
            ->assertRedirect();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<html lang="ps" dir="rtl">', false)
            ->assertSee('bootstrap.rtl.min.css', false);

        $this->post(route('locale.update'), ['locale' => 'fa'])
            ->assertRedirect();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl">', false)
            ->assertSee('bootstrap.rtl.min.css', false);
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        $this->actingAs($this->createUser())
            ->post(route('locale.update'), ['locale' => 'fr'])
            ->assertSessionHasErrors('locale');
    }

    public function test_persian_is_the_default_locale_without_a_saved_preference(): void
    {
        $this->actingAs($this->createUser())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl">', false)
            ->assertSee('bootstrap.rtl.min.css', false);
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('A-long-password-123'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
