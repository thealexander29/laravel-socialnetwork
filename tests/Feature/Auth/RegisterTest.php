<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_register_can_be_submitted_by_guest(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $user = User::query()->first();
        $this->assertEquals($data['name'], $user->name);
        $this->assertEquals($data['email'], $user->email);
        $this->assertTrue(Hash::check($data['password'], $user->password));
    }

    public function test_an_auth_register_cannot_be_submitted_by_user(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->postJson(
            $this->getRegisterUri(),
            $data
        );
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_an_auth_register_with_empty_data_cannot_be_submitted(): void
    {
        $response = $this->postJson($this->getRegisterUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'name',
            'email',
            'password',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_auth_register_with_empty_name_cannot_be_submitted(): void
    {
        $data = [
            'name'                  => '',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('name');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_auth_register_with_invalid_type_of_name_cannot_be_submitted(): void
    {
        $data = [
            'name'                  => 123,
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('name');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_auth_register_with_empty_email_cannot_be_submitted(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => '',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_auth_register_with_invalid_type_of_email_cannot_be_submitted(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 123,
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_auth_register_with_invalid_value_format_of_email_cannot_be_submitted(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_auth_register_with_invalid_value_unique_of_email_cannot_be_submitted(): void
    {
        User::query()->forceCreate([
            'name'     => 'Test name',
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ]);
        $data = [
            'name'                  => 'Test name 2',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_an_auth_register_with_empty_password_cannot_be_submitted(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => '',
            'password_confirmation' => '',
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_auth_register_with_invalid_type_of_password_cannot_be_submitted(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 123123123,
            'password_confirmation' => 123123123,
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_auth_register_with_invalid_value_length_of_password_cannot_be_submitted(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test',
            'password_confirmation' => 'test',
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_auth_register_with_invalid_value_confirmation_of_password_cannot_be_submitted(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test',
        ];
        $response = $this->postJson($this->getRegisterUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }
}
