<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ScopeToBranch
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && !$user->hasAnyRole(['super-admin','admin','store-manager','accountant','hr'])) {
            // Attach branch_id to request for controllers to use
            $request->attributes->set('branch_id', $user->branch_id);
        }
        return $next($request);
    }
}