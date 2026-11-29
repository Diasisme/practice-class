<?php

namespace Tests\Feature;


Use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_visitor_can_register(): void
    {
        $response = $this->post('/register', [
            'name'                      => 'Budi',
            'email'                     => 'budi@email.com',
            'password'                  => 'rahasia1',
            'password_confirmation'     => 'rahasia1',
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('users', ['email' => 'budi@email.com']);
    }

    public function test_failed_login_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email'     => $user->email,
            'password'  => 'salah-besar',
        ]);

        $this->assertGuest();
    }
    
}
