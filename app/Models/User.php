<?php

namespace App\Models;

use App\Domain\Contract\UserInterface;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements UserInterface
{
    use Notifiable;

    protected $connection = 'mongodb';

    protected $collection = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'accessToken',
    ];

    protected $hidden = [
        'password',
        'accessToken',
    ];

    public function getId(): ?string
    {
        $id = $this->getKey();

        return $id === null ? null : (string) $id;
    }

    public function getEmail(): string
    {
        return (string) $this->email;
    }

    public function getPassword(): string
    {
        return (string) $this->getAuthPassword();
    }
}
