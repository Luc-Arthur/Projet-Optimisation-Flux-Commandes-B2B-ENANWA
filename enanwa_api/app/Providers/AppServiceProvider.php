<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Génère une URL de réinitialisation compatible avec un frontend (SPA)
        ResetPassword::createUrlUsing(function ($notifiable, string $token) {
            $frontendUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:3000'));
            $frontendUrl = rtrim($frontendUrl, '/');
            $email = urlencode($notifiable->getEmailForPasswordReset());
            return "$frontendUrl/reset-password?token=$token&email=$email";
        });
    }
}
