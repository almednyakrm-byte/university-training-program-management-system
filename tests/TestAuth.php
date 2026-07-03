<?php

namespace App\Tests\Unit\Service\Auth;

use PHPUnit\Framework\TestCase;
use App\Service\Auth\AuthService;
use App\Repository\UserRepository;
use App\Repository\TokenRepository;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|TokenRepository
     */
    private $tokenRepositoryMock;

    /**
     * @var LegacyMockInterface|UserRepository
     */
    private $userRepositoryMock;

    protected function setUp(): void
    {
        $this->tokenRepositoryMock = Mockery::mock(TokenRepository::class);
        $this->userRepositoryMock = Mockery::mock(UserRepository::class);
    }

    public function testLoginSuccess()
    {
        // Arrange
        $authService = new AuthService($this->userRepositoryMock, $this->tokenRepositoryMock);
        $username = 'test_user';
        $password = 'test_password';
        $expectedToken = 'test_token';

        // Mock UserRepository to return a user with the given username and password
        $this->userRepositoryMock->shouldReceive('getUserByUsername')->with($username)->andReturn(
            Mockery::mock(\App\Entity\User::class)->makePartial()->shouldReceive('getPassword')->andReturn($password)->getMock()
        );

        // Mock TokenRepository to generate a token
        $this->tokenRepositoryMock->shouldReceive('generateToken')->andReturn($expectedToken);

        // Act
        $token = $authService->login($username, $password);

        // Assert
        $this->assertEquals($expectedToken, $token);
        $this->assertTrue($token !== null);
    }

    public function testRegisterSuccess()
    {
        // Arrange
        $authService = new AuthService($this->userRepositoryMock, $this->tokenRepositoryMock);
        $username = 'test_user';
        $password = 'test_password';
        $expectedToken = 'test_token';

        // Mock UserRepository to save a new user
        $this->userRepositoryMock->shouldReceive('saveUser')->with(
            Mockery::mock(\App\Entity\User::class)->makePartial()->shouldReceive('getUsername')->andReturn($username)->shouldReceive('getPassword')->andReturn($password)->getMock()
        )->andReturn(Mockery::mock(\App\Entity\User::class)->makePartial()->shouldReceive('getId')->andReturn(1)->getMock());

        // Mock TokenRepository to generate a token
        $this->tokenRepositoryMock->shouldReceive('generateToken')->andReturn($expectedToken);

        // Act
        $token = $authService->register($username, $password);

        // Assert
        $this->assertEquals($expectedToken, $token);
        $this->assertTrue($token !== null);
    }

    public function tearDown(): void
    {
        Mockery::close();
    }
}