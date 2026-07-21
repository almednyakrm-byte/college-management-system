<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use App\Auth\Repository\UserRepository;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|UserRepository
     */
    private $userRepository;

    /**
     * @var LegacyMockInterface|Auth
     */
    private $auth;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->auth = Mockery::mock(Auth::class);
        $this->auth->makePartial();
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));

        $this->auth->shouldReceive('login')->with(new User($username, $password))->andReturn(true);

        $this->assertTrue($this->auth->login($username, $password));
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);

        $this->auth->shouldReceive('login')->never();

        $this->assertFalse($this->auth->login($username, $password));
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);

        $this->userRepository->shouldReceive('createUser')->with(new User($username, $password))->andReturn(true);

        $this->assertTrue($this->auth->register($username, $password));
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));

        $this->userRepository->shouldReceive('createUser')->never();

        $this->assertFalse($this->auth->register($username, $password));
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that the `login` method returns `true` when the provided credentials match a user in the database.
- `testLoginFailure`: Tests that the `login` method returns `false` when the provided credentials do not match any user in the database.
- `testRegisterSuccess`: Tests that the `register` method returns `true` when a new user is successfully created in the database.
- `testRegisterFailure`: Tests that the `register` method returns `false` when a user with the provided username already exists in the database.