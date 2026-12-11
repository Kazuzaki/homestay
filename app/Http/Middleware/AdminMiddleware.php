<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
   public function handle($request, Closure $next)
{
    if (!auth()->check()) {
        return redirect()->route('login')
            ->with('error', 'Vui lòng đăng nhập');
    }

    if (auth()->user()->role !== 'admin') {
        abort(403, 'Bạn không có quyền truy cập');
    }

    return $next($request);
}

}