<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    // ... existing code ...
    protected $routeMiddleware = [
        // ... existing code ...
        'scope.branch' => \App\Http\Middleware\ScopeToBranch::class,
    ];
}