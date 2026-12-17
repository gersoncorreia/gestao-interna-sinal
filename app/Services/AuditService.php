<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    public function log(
        string $event,
        string $module,
        string $action,
        ?Model $auditable = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $targetUserId = null,
        ?int $targetRoleId = null,
        ?User $actor = null,
        string $origin = 'web'
    ): AuditLog {
        $actor = $actor ?? Auth::user();
        $request = request();

        return AuditLog::create([
            'company_id' => $actor?->company_id ?? ($auditable && isset($auditable->company_id) ? $auditable->company_id : null),
            'user_id' => $actor?->id,
            'event' => $event,
            'module' => $module,
            'action' => $action,
            'auditable_type' => $auditable ? $auditable->getMorphClass() : null,
            'auditable_id' => $auditable?->getKey(),
            'target_user_id' => $targetUserId,
            'target_role_id' => $targetRoleId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? mb_substr((string) $request->userAgent(), 0, 500) : null,
            'device' => $this->detectDevice($request?->userAgent()),
            'origin' => app()->runningInConsole() ? 'console' : $origin,
            'created_at' => now(),
        ]);
    }

    private function detectDevice(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'unknown';
        }
        $ua = strtolower($userAgent);
        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
            return 'mobile';
        }
        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
            return 'tablet';
        }

        return 'desktop';
    }
}
