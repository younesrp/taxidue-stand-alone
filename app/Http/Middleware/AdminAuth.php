<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role = null): Response
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        if ($role && session('admin_role') !== $role && session('admin_role') !== 'super') {
            abort(403, 'Accès non autorisé');
        }
        
        return $next($request);
    }
}
