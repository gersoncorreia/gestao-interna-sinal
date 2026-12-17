<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->isActiveAccount()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Conta suspensa ou inativa.'], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Sua conta foi suspensa ou desativada pelo administrador.',
            ]);
        }

        return $next($request);
    }
}
