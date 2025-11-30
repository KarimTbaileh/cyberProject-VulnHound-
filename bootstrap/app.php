<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // إعدادات الميدلوير إن وجدت
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // إعدادات الاستثناءات إن وجدت
    })
    ->withCommands() // هذا يكفي لتسجيل الأوامر مثل scan:import-results
    ->create();
