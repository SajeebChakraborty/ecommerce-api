<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_and_login()
    {
        $resp = $this->postJson('/api/v1/auth/register', [
            'name'=>'Test','email'=>'t@example.com','password'=>'secret'
        ]);
        $resp->assertStatus(200);
        $this->assertDatabaseHas('users', ['email'=>'t@example.com']);

        $login = $this->postJson('/api/v1/auth/login', ['email'=>'t@example.com','password'=>'secret']);
        $login->assertStatus(200)->assertJsonStructure(['access_token']);
    }
}
