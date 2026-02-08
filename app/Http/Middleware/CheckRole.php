<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! Auth::check()) {
            // If it's an API request, return JSON
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Unauthorized'
                ], 401);
            }
            return redirect('/login');
        }

        $user = Auth::user();

        // Admin luôn được phép qua tất cả route có middleware role:...
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Nếu không có roles được chỉ định, cho qua
        if (empty($roles)) {
            return $next($request);
        }

        // Lấy tất cả roles từ middleware parameter (có thể được tách bằng |)
        $allowedRoles = [];
        foreach ($roles as $role) {
            // Split bằng | nếu có nhiều role trong một parameter
            $allowedRoles = array_merge($allowedRoles, explode('|', $role));
        }

        // Kiểm tra xem role của user có nằm trong danh sách cho phép không
        if (in_array($user->role, $allowedRoles)) {
            return $next($request);
        }

        // Nếu không khớp → từ chối truy cập
        // If it's an API request, return JSON
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Forbidden'
            ], 403);
        }

        return redirect()->route('login')
            ->with('error', 'Bạn không có quyền truy cập trang này.');
    }
}
