<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Orçamento {{ $quote->code }}-V{{ $quote->current_version }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; margin: 22px; }
        .header { border-bottom: 2px solid #FABB18; padding-bottom: 10px; margin-bottom: 16px; display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; font-size: 10px; text-transform: uppercase; }
        .totals { margin-top: 14px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <strong style="font-size: 16px;">SINAL — Proposta Comercial</strong><br>
            Orçamento: <strong>{{ $quote->code }}-V{{ $quote->current_version }}</strong><br>
            Cliente: <strong>{{ $quote->customer?->legal_name }}</strong>
        </div>
        <div style="text-align: right;">
            Emissão: {{ $quote->created_at?->format('d/m/Y') }}<br>
            Validade: {{ $quote->valid_until?->format('d/m/Y') ?? '15 dias' }}<br>
            Pagamento: {{ $quote->payment_condition ?: 'A combinar' }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Código Ref.</th>
                <th>Descrição</th>
                <th>Material</th>
                <th>Qtd</th>
                <th>Valor Unit.</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($quote->items as $it)
                <tr>
                    <td>{{ $it->reference_code ?: '—' }}</td>
                    <td>{{ $it->description }}</td>
                    <td>{{ $it->material ?: '—' }}</td>
                    <td>{{ $it->quantity }} {{ $it->unit }}</td>
                    <td>R$ {{ number_format((float) $it->unit_price, 2, ',', '.') }}</td>
                    <td><strong>R$ {{ number_format((float) $it->total_price, 2, ',', '.') }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div>Subtotal: R$ {{ number_format((float) $quote->subtotal_amount, 2, ',', '.') }}</div>
        @if ((float) $quote->freight_amount > 0) <div>Frete: R$ {{ number_format((float) $quote->freight_amount, 2, ',', '.') }}</div> @endif
        @if ((float) $quote->installation_amount > 0) <div>Instalação: R$ {{ number_format((float) $quote->installation_amount, 2, ',', '.') }}</div> @endif
        @if ((float) $quote->discount_amount > 0) <div>Desconto: - R$ {{ number_format((float) $quote->discount_amount, 2, ',', '.') }}</div> @endif
        <div style="font-size: 15px; margin-top: 6px;"><strong>TOTAL: R$ {{ number_format((float) $quote->total_amount, 2, ',', '.') }}</strong></div>
    </div>
</body>
</html>
