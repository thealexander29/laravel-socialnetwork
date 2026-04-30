<?php

namespace Tests\Feature\Auth;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'users';
    protected const LOGIN_URI = '/login';
    protected const REGISTER_URI = '/register';
    protected const LOGOUT_URI = '/logout';

    protected function getLoginUri(): string
    {
        return self::LOGIN_URI;
    }

    protected function getRegisterUri(): string
    {
        return self::REGISTER_URI;
    }

    protected function getLogoutUri(): string
    {
        return self::LOGOUT_URI;
    }
}
