<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckModuleAccess
{
    public function handle(Request $request, Closure $next, $moduleName)
    {
        if (Auth::check() && Auth::user()->hasModule($moduleName)) {
            return $next($request);
        }

        session()->flash('warning', 'No tienes permiso para acceder a este módulo.');
        return redirect()->route('dashboard');
    }
}