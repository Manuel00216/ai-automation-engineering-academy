<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Sends a signed-in learner who has not chosen study days to do that first. */
class EnsureEnrolled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->enrollments()->exists()) {
            return redirect()->route('enroll');
        }

        return $next($request);
    }
}
