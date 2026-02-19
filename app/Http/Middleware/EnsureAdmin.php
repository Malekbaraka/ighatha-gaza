<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Schema;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || !Schema::hasColumn('users','is_admin') || !$user->is_admin) {
            abort(403, 'غير مصرح.');
        }
        return $next($request);
    }
}
