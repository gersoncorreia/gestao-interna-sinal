<?php

namespace App\Services;

/**
 * Seção 110.3 — Proteção contra vazamento de preços/valores em textos, observações e nomes de arquivo
 * destinados aos documentos técnicos de Design e Produção (Folha de Figuras, Mockups e OS sem valores).
 */
class ContentLeakGuardService
{
    private const PATTERNS = [
        '/R\$\s*\d+/iu' => 'Símbolo monetário (R$) detectado',
        '/\b(preço|preco|valor\s+total|valor\s+unit[aá]rio|orçamento|orcamento|desconto\s+de\s+\d+|margem\s+de\s+\d+|faturamento|comiss[aã]o|boleto|pix\s+de)\b/iu' => 'Termo comercial/financeiro detectado',
        '/\b\d{1,3}(\.\d{3})*,\d{2}\s*(reais|brl)\b/iu' => 'Valor monetário por extenso detectado',
    ];

    /**
     * Analisa uma lista de textos (observações, título, nome de arquivo, metadados).
     *
     * @param array<string, string|null> $fields
     * @return array{flagged: bool, reasons: list<string>}
     */
    public function inspect(array $fields): array
    {
        $reasons = [];

        foreach ($fields as $fieldName => $content) {
            if (!is_string($content) || trim($content) === '') {
                continue;
            }

            foreach (self::PATTERNS as $regex => $label) {
                if (preg_match($regex, $content)) {
                    $reasons[] = "{$label} no campo '{$fieldName}'.";
                }
            }
        }

        return [
            'flagged' => !empty($reasons),
            'reasons' => array_values(array_unique($reasons)),
        ];
    }
}
