<?php

namespace App\Providers;

// Ligne 1 : Importez la classe Schema
use Illuminate\Support\Facades\Schema; 
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    // ...

    public function boot(): void
    {
        // Ligne 2 : Définissez la longueur de chaîne par défaut
        Schema::defaultStringLength(191); 
    }
}