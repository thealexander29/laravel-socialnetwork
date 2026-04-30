<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_login_can_be_submitted_by_guest(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ];
        User::factory()->create($data);
        $response = $this->postJson($this->getLoginUri(), $data);
        $response->assertNoContent();
    }

    public function test_an_auth_login_cannot_be_submitted_by_auth_user(): void
    {
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ];
        $user = User::factory()->create($data);
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->postJson(
            $this->getLoginUri(),
            $data
        );
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_auth_login_with_empty_data_cannot_be_submitted(): void
    {
        User::factory()->create();
        $response = $this->postJson($this->getLoginUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'email',
            'password',
        ]);
    }

    public function test_an_auth_login_with_empty_email_cannot_be_submitted(): void
    {
        User::factory()->create([
            'password' => 'test_password',
        ]);
        $data = [
            'email'    => '',
            'password' => 'test_password',
        ];
        $response = $this->postJson($this->getLoginUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
    }

    public function test_an_auth_login_with_invalid_type_of_email_cannot_be_submitted(): void
    {
        User::factory()->create([
            'password' => 'test_password',
        ]);
        $data = [
            'email'    => 123,
            'password' => 'test_password',
        ];
        $response = $this->postJson($this->getLoginUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
    }

    public function test_an_auth_login_with_invalid_value_of_email_cannot_be_submitted(): void
    {
        User::factory()->create([
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ]);
        $data = [
            'email'    => 'test_email2@test.ru',
            'password' => 'test_password',
        ];
        $response = $this->postJson($this->getLoginUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
    }

    public function test_an_auth_login_with_empty_password_cannot_be_submitted(): void
    {
        User::factory()->create([
            'email' => 'test_email@test.ru',
        ]);
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => '',
        ];
        $response = $this->postJson($this->getLoginUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_an_auth_login_with_invalid_type_of_password_cannot_be_submitted(): void
    {
        User::factory()->create([
            'email' => 'test_email@test.ru',
        ]);
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => 123123123,
        ];
        $response = $this->postJson($this->getLoginUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_an_auth_login_with_invalid_value_of_password_cannot_be_submitted(): void
    {
        User::factory()->create([
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ]);
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => 'test_password2',
        ];
        $response = $this->postJson($this->getLoginUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
    }
}
