<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    //kiểm tra người dùng đã đăng nhập và có vai trò admin hay không
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('auth.login');
        };
        if(Auth::user()->roles->contains('role_name', 'admin')){
            return $next($request);
        }
        return redirect()->route('index')->with('message', 'Bạn không có quyền truy cập trang này');
    }
}