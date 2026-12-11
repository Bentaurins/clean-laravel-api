<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Contract\UserInterface;
use App\Domain\Contract\UserRepositoryInterface;
use App\Models\User;
use RuntimeException;

final class MongoUserRepository implements UserRepositoryInterface
{
    public function findByEmail(
        string $email
    ): ?UserInterface {
        return User::where('email', $email)->first();
    }

    public function saveAccessToken(
        string $userId,
        string $accessToken
    ): void {
        $user = User::find($userId);

        if ($user === null) {
            throw new RuntimeException('User not found');
        }

        $user->accessToken = $accessToken;
        $user->save();
    }
}
