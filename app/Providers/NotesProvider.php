<?php

namespace App\Providers;

use App\Repository\NotesRepository;
use App\Repository\NotesRepositoryInterface;
use App\Services\NotesService;
use App\Services\NotesServiceInterface;
use Illuminate\Support\ServiceProvider;

class NotesProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(NotesServiceInterface::class, NotesService::class);

        $this->app->singleton(NotesRepositoryInterface::class, NotesRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
