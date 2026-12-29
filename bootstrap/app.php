<?php

use App\Http\Middleware\EnsureAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => EnsureAdmin::class]);
        $middleware->trustProxies(at: '*');

        // Un visiteur non connecté est renvoyé vers la bonne page de connexion.
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('admin', 'admin/*')
            ? route('admin.login')
            : route('login'));

        // Les prestataires de paiement appellent ces adresses sans jeton de formulaire.
        $middleware->validateCsrfTokens(except: ['paiement/notification/*']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
