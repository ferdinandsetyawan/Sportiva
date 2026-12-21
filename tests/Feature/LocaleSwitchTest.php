<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_switches_between_indonesian_and_english(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke Sportiva');

        $this->from('/login')
            ->post('/locale', ['locale' => 'en'])
            ->assertRedirect('/login')
            ->assertSessionHas('locale', 'en');

        $this->get('/login')->assertOk()->assertSee('Sign in to Sportiva');

        $this->from('/login')
            ->post('/locale', ['locale' => 'id'])
            ->assertRedirect('/login')
            ->assertSessionHas('locale', 'id');

        $this->get('/login')->assertOk()->assertSee('Masuk ke Sportiva');
    }

    public function test_invalid_locale_is_rejected(): void
    {
        $this->from('/')
            ->post('/locale', ['locale' => 'fr'])
            ->assertSessionHasErrors('locale');
    }

    public function test_form_request_validation_messages_follow_active_locale(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->withSession(['locale' => 'id'])
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'role' => 'invalid-role',
                'password' => '123',
            ])
            ->assertSessionHasErrors([
                'name' => 'Nama lengkap wajib diisi.',
                'email' => 'Alamat email harus berupa alamat email yang valid.',
            ]);

        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'role' => 'invalid-role',
                'password' => '123',
            ])
            ->assertSessionHasErrors([
                'name' => 'The Full name field is required.',
                'email' => 'The Email address field must be a valid email address.',
            ]);
    }
}
