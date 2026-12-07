<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // Tambahkan baris ini

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Mendefinisikan Gate (Gerbang Akses) khusus Owner
        Gate::define('isOwner', function ($user) {
            return $user->role === 'owner';
        });
    }
}