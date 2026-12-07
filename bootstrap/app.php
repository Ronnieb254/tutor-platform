<?php

use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\EnsureTutorContractAccepted;
use App\Http\Middleware\CurriculumVariant;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withProviders([
        App\Providers\SchemaCheckServiceProvider::class,
    ])
    ->withMiddleware(function (Middleware $middleware) {
        // Exclude Daraja M-Pesa callback from CSRF (Safaricom POSTs without a token)
        $middleware->validateCsrfTokens(except: [
            'api/daraja/callback',
            'api/paystack/webhook',
        ]);

        // Register named middleware alias
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'tutor.contract' => EnsureTutorContractAccepted::class,
        ]);
        
        // Apply global middleware
        $middleware->append(CurriculumVariant::class);
        $middleware->append(EnsureTutorContractAccepted::class);
        
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
