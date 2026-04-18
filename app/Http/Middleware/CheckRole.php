<?php
// app/Http/Middleware/CheckRole.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Проверяем авторизацию
        if (!auth()->check()) {
            return redirect('/login');
        }
        
        // Администратор имеет доступ ко всему
        if (auth()->user()->isAdmin()) {
            return $next($request);
        }
        
        // Для не-администраторов проверяем конкретную роль
        if ($role === 'owner' && !auth()->user()->isOwner()) {
            abort(403, 'Доступ только для рекламодателей');
        }
        
        if ($role === 'developer' && !auth()->user()->isDeveloper()) {
            abort(403, 'Доступ только для веб-мастеров');
        }
        
        // Если роль не совпадает
        abort(403, 'У вас нет доступа к этому разделу');
    }
}