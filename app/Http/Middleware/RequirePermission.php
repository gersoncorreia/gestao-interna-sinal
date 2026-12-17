<?php

namespace App\Http\Middleware;

use App\Services\AuthorizationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePermission
{
    public function __construct(private readonly AuthorizationService $authz)
    {
    }

    public function handle(Request $request, Closure $next, string $permissionKey, ?string $minScope = null): Response
    {
        $user = $request->user();

        if (!$user || !$user->isActiveAccount()) {
            abort(403, 'Usuário não autenticado ou conta suspensa.');
        }

        if (!$this->authz->can($user, $permissionKey, $minScope)) {
            abort(403, 'Acesso negado pela política de permissões do servidor.');
        }

        return $next($request);
    }
}
