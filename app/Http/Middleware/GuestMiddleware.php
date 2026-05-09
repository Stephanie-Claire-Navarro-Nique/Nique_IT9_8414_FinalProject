<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestMiddleware {
    public function handle(Request $request, Closure $next) {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('dashboard');
        }
        if (Auth::guard('staff')->check()) {
            return redirect()->route('staff.queue');
        }
        return $next($request);
    }
}
