<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middleware = [
        // ... existing code ...
        \App\Http\Middleware\SecurityHeaders::class,
    ];

    protected $routeMiddleware = [
        // ... existing code ...
        'scope.branch' => \App\Http\Middleware\ScopeToBranch::class,
    ];
}