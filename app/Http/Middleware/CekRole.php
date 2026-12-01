<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (!in_array($request->user()->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses.');
        }
        return $next($request);
    }
}
