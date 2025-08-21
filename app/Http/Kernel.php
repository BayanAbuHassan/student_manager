<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * Global HTTP middleware stack.
     */
    protected $middleware = [
        // هنا ممكن تحط Middleware العالمية إذا عندك
        // مثال: \App\Http\Middleware\TrustProxies::class,
    ];

    /**
     * Middleware for specific routes.
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'isAdmin' => \App\Http\Middleware\IsAdmin::class,
    ];
}
