<?php

namespace App\Providers;

use App\Application\UseCases\Post\CreatePost;
use Illuminate\Support\ServiceProvider;

class UseCaseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(CreatePost::class, function ($app) {
            return new CreatePost(
                $app->make(\App\Domain\Repositories\PostRepositoryInterface::class)
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
