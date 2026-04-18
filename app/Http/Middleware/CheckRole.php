<?php
// app/Http/Middleware/CheckRole.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }
        
        if ($role === 'admin' && !auth()->user()->isAdmin()) {
            abort(403, 'Доступ только для администратора');
        }
        
        if ($role === 'owner' && !auth()->user()->isOwner()) {
            abort(403, 'Доступ только для рекламодателей');
        }
        
        if ($role === 'developer' && !auth()->user()->isDeveloper()) {
            abort(403, 'Доступ только для веб-мастеров');
        }
        
        return $next($request);
    }
}