<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleAndStatus
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Luồng ngoại lệ 5b trong UC01: Tài khoản bị khóa (status = 0)
        if ($user->status == 0) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Tài khoản của bạn đã bị tạm khóa, vui lòng liên hệ Quản trị viên.'
            ]);
        }

        // Kiểm tra vai trò truy cập
        if (!in_array($user->role, $roles)) {
            abort(403, 'Bạn không có quyền truy cập vào phân hệ này.');
        }

        return $next($request);
    }
}