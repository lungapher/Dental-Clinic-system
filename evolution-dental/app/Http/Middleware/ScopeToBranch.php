<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ScopeToBranch
{
	public function handle(Request $request, Closure $next): Response
	{
		$branchId = (int) ($request->header('X-Branch-Id') ?? $request->query('branch_id'));
		if ($branchId > 0 && $request->user()) {
			// Attach current branch id to request for downstream queries
			$request->attributes->set('current_branch_id', $branchId);
		}
		return $next($request);
	}
}