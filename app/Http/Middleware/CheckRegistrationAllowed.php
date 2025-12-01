<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRegistrationAllowed
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if a developer already exists and add a note to the session
        if (User::where('role', 'developer')->exists()) {
            session()->flash('registration_note', 'Note: A developer account already exists. You will be registered as a regular user.');
        }

        return $next($request);
    }
}
