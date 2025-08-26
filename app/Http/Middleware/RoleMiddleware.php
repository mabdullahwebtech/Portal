<?php
// namespace App\Http\Middleware;
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // public function handle(Request $request, Closure $next, string $role = null)
    // {
    //     // Remove the role check, so anyone can log in
    //     if (!auth()->check()) {
    //         return redirect()->route('login'); // Redirect to login if not authenticated
    //     }

    //     return $next($request); // Continue if user is authenticated
    // }
}
