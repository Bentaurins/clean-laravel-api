<?php
namespace App\Providers;
use App\Domain\Contract\UserRepositoryInterface;
use App\Domain\Contract\PasswordHasherInterface;
use App\Domain\Contract\TokenGeneratorInterface;
use App\Infrastructure\Persistence\MongoUserRepository;
use App\Infrastructure\Security\LaravelPasswordHasher;
use App\Infrastructure\Security\JwtTokenGenerator;
use App\Security\MongoUserProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            UserRepositoryInterface::class,
            MongoUserRepository::class
        );

        $this->app->bind(
            PasswordHasherInterface::class,
            LaravelPasswordHasher::class
        );

        $this->app->bind(
            TokenGeneratorInterface::class,
            function ($app) {
                return new JwtTokenGenerator(
                    (string) $app['config']->get('jwt.secret')
                );
            }
        );
    }

    public function boot(): void
    {
        Auth::provider(
            'mongodb-custom',
            function ($app, array $config) {
                return $app->make(MongoUserProvider::class);
            }
        );
    }
}
