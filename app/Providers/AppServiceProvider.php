<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
    use App\Repositories\Auth\AuthRepository;
use App\Repositories\Auth\AuthRepositoryInterface;
use App\Repositories\Governorate\GovernorateRepository;
use App\Repositories\Governorate\GovernorateRepositoryInterface;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    

public function register(): void
{
    $this->app->bind(
        AuthRepositoryInterface::class,
        AuthRepository::class
    );

  $this->app->bind(
    \App\Repositories\Category\CategoryRepositoryInterface::class,
    \App\Repositories\Category\CategoryRepository::class
);
$this->app->bind(
    \App\Repositories\Tag\TagRepositoryInterface::class,
    \App\Repositories\Tag\TagRepository::class
);

    $this->app->bind(
        \App\Repositories\Post\PostRepositoryInterface::class,
        \App\Repositories\Post\PostRepository::class
    );
   $this->app->bind(
    \App\Repositories\Comment\CommentRepositoryInterface::class,
    \App\Repositories\Comment\CommentRepository::class
);
}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
