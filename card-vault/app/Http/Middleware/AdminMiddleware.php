<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // 1. Обов'язково імпортуємо фасад Auth

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 2. Використовуємо Auth:: замість auth()
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Доступ обмежено! Ви не є адміністратором.');
        }

        return $next($request);
    }
}