<?php

namespace Tests\Unit;

use App\Domain\Contract\UserRepositoryInterface;
use App\Domain\Contract\PasswordHasherInterface;
use App\Models\User;
use App\Security\MongoUserProvider;
use Illuminate\Contracts\Hashing\Hasher;
use PHPUnit\Framework\TestCase;

final class MongoUserProviderTest extends TestCase
{
    public function testRecuperaUsuarioExistente(): void
    {
        $email = 'teste@exemplo.com';

        $user = new User();
        $user->email = $email;

        $repository = $this->createMock(
            UserRepositoryInterface::class
        );

        $repository->expects($this->once())
            ->method('findByEmail')
            ->with($email)
            ->willReturn($user);

        $provider = new MongoUserProvider(
            $this->createMock(Hasher::class),
            $repository,
            $this->createMock(PasswordHasherInterface::class)
        );

        $result = $provider->retrieveByCredentials([
            'email' => $email,
        ]);

        $this->assertSame($user, $result);
    }

    public function testRetornaNullParaUsuarioInexistente(): void
    {
        $email = 'inexistente@exemplo.com';

        $repository = $this->createMock(
            UserRepositoryInterface::class
        );

        $repository->expects($this->once())
            ->method('findByEmail')
            ->with($email)
            ->willReturn(null);

        $provider = new MongoUserProvider(
            $this->createMock(Hasher::class),
            $repository,
            $this->createMock(PasswordHasherInterface::class)
        );

        $result = $provider->retrieveByCredentials([
            'email' => $email,
        ]);

        $this->assertNull($result);
    }

    public function testValidaCredenciais(): void
    {
        $user = new User();
        $password = '123456';

        $passwordHasher = $this->createMock(
            PasswordHasherInterface::class
        );

        $passwordHasher->expects($this->once())
            ->method('verify')
            ->with($user, $password)
            ->willReturn(true);

        $provider = new MongoUserProvider(
            $this->createMock(Hasher::class),
            $this->createMock(UserRepositoryInterface::class),
            $passwordHasher
        );

        $result = $provider->validateCredentials(
            $user,
            ['password' => $password]
        );

        $this->assertTrue($result);
    }
}
