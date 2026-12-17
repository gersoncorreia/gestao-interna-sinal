<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>{{ $doc['document_type'] }} — {{ $doc['code'] }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; margin: 20px; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 10px; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center; }
        .box { border: 1px solid #d1d5db; padding: 10px; margin-bottom: 12px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; font-size: 10px; text-transform: uppercase; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <strong>SINAL — {{ $doc['document_type'] }}</strong><br>
            Número: <strong>{{ $doc['code'] }}</strong> | Prioridade: <strong>{{ strtoupper($doc['priority']) }}</strong><br>
            Prazo: <strong>{{ $doc['due_date'] ?: 'A definir' }}</strong> | Destino: {{ $doc['destination'] ?: '—' }}
        </div>
        @if ($doc['qr_svg'])
            <div style="width: 78px; height: 78px;">{!! $doc['qr_svg'] !!}</div>
        @endif
    </div>

    <div class="box">
        <strong>{{ $doc['title'] }}</strong><br>
        <p>{{ $doc['description'] }}</p>
        <strong>Instruções Técnicas:</strong>
        <p>{{ $doc['technical_instructions'] ?: 'Seguir padrão técnico aprovado.' }}</p>
    </div>

    @if (!empty($doc['items']))
        <table>
            <thead>
                <tr>
                    <th>Código Ref.</th>
                    <th>Descrição Técnica</th>
                    <th>Medidas</th>
                    <th>Quantidade</th>
                    <th>Material / Acabamento</th>
                    <th>Escopo</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($doc['items'] as $it)
                    <tr>
                        <td><strong>{{ $it['reference_code'] ?: '—' }}</strong></td>
                        <td>{{ $it['description'] }}</td>
                        <td>{{ $it['dimensions'] }}</td>
                        <td><strong>{{ $it['quantity'] }} {{ $it['unit'] }}</strong></td>
                        <td>{{ $it['material'] ?: '—' }} {{ $it['finish'] ? ' / ' . $it['finish'] : '' }}</td>
                        <td>{{ $it['service_scope'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="box" style="margin-top: 12px;">
        <strong>Responsáveis Atribuídos:</strong>
        <ul>
            @foreach ($doc['assignments'] as $a)
                <li>{{ $a['user_name'] }} — {{ $a['stage'] ?: 'Operação' }} ({{ $a['status'] }})</li>
            @endforeach
        </ul>
    </div>
</body>
</html>
