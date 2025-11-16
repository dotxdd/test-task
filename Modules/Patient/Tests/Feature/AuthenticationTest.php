<?php

namespace Modules\Patient\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Patient\Models\Patient;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase; 

    /**
     * Test: Sprawdza, czy logowanie z błędnym hasłem i loginem jest odrzucane.
     * @test
     */
    public function it_rejects_login_with_incorrect_password_and_login(): void
    {
        $response = $this->postJson('/api/login', [
            'login' => 'TestUser',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401);
    }
}