<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->session()->get('admin_user_id');

        if (! $userId) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
        }

        $user = User::find($userId);

        if (! $user) {
            $request->session()->forget(['admin_user_id', 'admin_user_name', 'admin_user_email']);
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('error', 'Sesi login Anda tidak valid. Silakan login kembali.');
        }

        if (! Auth::check() || Auth::id() !== $user->id) {
            Auth::setUser($user);
        }

        return $next($request);
    }
}
