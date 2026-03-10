<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\GovernorateRepository;
use App\Repositories\GovernorateRepositoryInterface;
class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        

        
        $this->app->bind(
            \App\Repositories\Auth\AuthRepositoryInterface::class,
            \App\Repositories\Auth\AuthRepository::class
      );
       $this->app->bind(
        GovernorateRepositoryInterface::class,
        GovernorateRepository::class
    );

      
      


    }

    public function boot()
    {
        //
    }
}
