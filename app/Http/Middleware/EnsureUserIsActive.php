<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $pendingUserId = $request->hasSession()
            ? $request->session()->get('login.id')
            : null;

        if (($user && ! $user->is_active) ||
            ($pendingUserId && ! User::query()->whereKey($pendingUserId)->where('is_active', true)->exists())) {
            if ($request->hasSession()) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'This account is inactive.'], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => 'This account is inactive. Contact an administrator for help.',
            ]);
        }

        return $next($request);
    }
}
