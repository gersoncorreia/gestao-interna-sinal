<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class CodeGeneratorService
{
    public function nextCode(string $table, string $prefix, bool $includeYear = true, int $pad = 6): string
    {
        $yearPart = $includeYear ? now()->format('Y') . '-' : '';
        $fullPrefix = "{$prefix}-{$yearPart}";

        $lastCode = DB::table($table)
            ->where('code', 'like', $fullPrefix . '%')
            ->orderByDesc('id')
            ->value('code');

        $nextNumber = 1;
        if ($lastCode) {
            $suffix = substr($lastCode, strlen($fullPrefix));
            if (is_numeric($suffix)) {
                $nextNumber = ((int) $suffix) + 1;
            }
        }

        return $fullPrefix . str_pad((string) $nextNumber, $pad, '0', STR_PAD_LEFT);
    }
}
