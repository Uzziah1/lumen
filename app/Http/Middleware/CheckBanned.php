<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckBanned
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && $request->user()->is_banned) {
            $request->user()->tokens()->delete();
            return response()->json([
                'message' => 'Votre compte a été suspendu. Raison : ' . $request->user()->banned_reason,
            ], 403);
        }

        return $next($request);
    }
}