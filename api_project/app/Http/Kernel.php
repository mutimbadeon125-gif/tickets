<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's route middleware.
     * Keep this file minimal: we only add the `admin` alias here so routes can use it.
     */
    // Older Laravel versions use $routeMiddleware
    protected $routeMiddleware = [
        'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
    ];

    // Newer Laravel versions (10+) use $middlewareAliases — register there too to be safe
    protected $middlewareAliases = [
        'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
    ];
}
