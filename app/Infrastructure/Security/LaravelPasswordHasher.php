<?php

namespace App\Infrastructure\Security;

use App\Domain\Contract\PasswordHasherInterface;
use App\Domain\Contract\UserInterface;
use Illuminate\Contracts\Hashing\Hasher;

final class LaravelPasswordHasher implements PasswordHasherInterface
{
    public function __construct(
        private readonly Hasher $hasher
    ) {
    }

    public function verify(
        UserInterface $user,
        string $plainPassword
    ): bool {
        return $this->hasher->check(
            $plainPassword,
            $user->getPassword()
        );
    }
}
