<?php

namespace Tests\Feature\Api\V1;

use App\Models\Gender;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SignInTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_user_can_sign_in(): void
    {
        $gender = Gender::factory()->create();

        User::create([
            'fio' => 'Тестовый Пользователь',
            'birthday' => '2000-01-15',
            'gender_id' => $gender->id,
            'email' => 'signin@example.test',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/v1/auth/signin', [
            'email' => 'signin@example.test',
            'password' => 'password',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure(['status', 'token', 'id', 'fio'])
            ->assertJsonPath('status', 'success');
    }

    public function test_sign_in_returns_401_for_wrong_password(): void
    {
        $gender = Gender::factory()->create();

        User::create([
            'fio' => 'Тестовый Пользователь',
            'birthday' => '2000-01-15',
            'gender_id' => $gender->id,
            'email' => 'signin@example.test',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/v1/auth/signin', [
            'email' => 'signin@example.test',
            'password' => 'wrong-password',
        ]);

        $response
            ->assertUnauthorized()
            ->assertJson([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ]);
    }

    public function test_sign_in_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/auth/signin', []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }
}
