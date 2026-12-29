<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'account.active' => \App\Http\Middleware\EnsureAccountIsActive::class,
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\CheckSystemEnabled::class,
        ]);

        // کاربر لاگین‌نکرده: پنل مالک به ورود مالک، بقیه به ورود عادی هدایت شوند
        $middleware->redirectGuestsTo(fn ($request) => $request->is('owner-panel*')
            ? route('owner.login')
            : route('login'));

        // مالک واردشده اگر دوباره صفحه ورود را باز کرد، به پنل خودش برود
        $middleware->redirectUsersTo(fn ($request) => $request->is('owner-panel*')
            ? route('owner.dashboard')
            : route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
