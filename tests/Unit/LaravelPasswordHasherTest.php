<?php

namespace Tests\Unit;

use App\Infrastructure\Security\LaravelPasswordHasher;
use App\Models\User;
use Illuminate\Hashing\BcryptHasher;
use PHPUnit\Framework\TestCase;

final class LaravelPasswordHasherTest extends TestCase
{
    private LaravelPasswordHasher $passwordHasher;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $hasher = new BcryptHasher([
            'rounds' => 4,
        ]);

        $this->passwordHasher = new LaravelPasswordHasher(
            $hasher
        );

        $this->user = new User();

        $this->user->password = $hasher->make('123456');
    }

    public function testAceitaSenhaCorreta(): void
    {
        $this->assertTrue(
            $this->passwordHasher->verify(
                $this->user,
                '123456'
            )
        );
    }

    public function testRejeitaSenhaIncorreta(): void
    {
        $this->assertFalse(
            $this->passwordHasher->verify(
                $this->user,
                'senha-incorreta'
            )
        );
    }

    public function testRejeitaSenhaVazia(): void
    {
        $this->assertFalse(
            $this->passwordHasher->verify(
                $this->user,
                ''
            )
        );
    }
}
