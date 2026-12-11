<?php

namespace App\Security;

use App\Domain\Contract\UserInterface;
use App\Domain\Contract\UserRepositoryInterface;
use App\Domain\Contract\PasswordHasherInterface;
use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Hashing\Hasher;

final class MongoUserProvider extends EloquentUserProvider
{
    public function __construct(
        Hasher $hasher,
        private readonly UserRepositoryInterface $userRepository,
        private readonly PasswordHasherInterface $passwordHasher
    ) {
        parent::__construct($hasher, User::class);
    }

    public function retrieveByCredentials(array $credentials)
    {
        $email = $credentials['email'] ?? null;

        if (!is_string($email) || trim($email) === '') {
            return null;
        }

        $user = $this->userRepository->findByEmail($email);

        return $user instanceof Authenticatable
            ? $user
            : null;
    }

    public function validateCredentials(
        Authenticatable $user,
        array $credentials
    ) {
        $password = $credentials['password'] ?? null;

        if (
            !$user instanceof UserInterface ||
            !is_string($password)
        ) {
            return false;
        }

        return $this->passwordHasher->verify(
            $user,
            $password
        );
    }
}
