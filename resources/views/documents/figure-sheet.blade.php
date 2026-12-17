<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>{{ $doc['document_type'] }} — {{ $doc['project_code'] }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; margin: 20px; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 8px; margin-bottom: 14px; display: flex; justify-content: space-between; }
        .badge { display: inline-block; padding: 2px 6px; font-size: 9px; font-weight: bold; border-radius: 3px; background: #e5e7eb; }
        .badge-ok { background: #d1fae5; color: #065f46; }
        .badge-warn { background: #fef3c7; color: #92400e; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #f3f4f6; font-size: 10px; text-transform: uppercase; }
        .thumb { width: 54px; height: 54px; border: 1px solid #9ca3af; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 11px; text-align: center; background: #f9fafb; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <strong>SINAL — {{ $doc['document_type'] }}</strong><br>
            Obra/Projeto: <strong>{{ $doc['project_code'] }}</strong> — {{ $doc['project_name'] }}
        </div>
        <div style="text-align: right;">
            Revisão: <strong>{{ $doc['revision'] }}</strong><br>
            Emitido em: {{ $doc['generated_at'] }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Figura</th>
                <th>Código / Variante</th>
                <th>Descrição Técnica</th>
                <th>Formato / Medidas</th>
                <th>Faces / Qtd</th>
                <th>Material / Película</th>
                <th>UF / Ponto</th>
                <th>Situação Vínculo</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($doc['items'] as $item)
                <tr>
                    <td><div class="thumb">{{ $item['reference_code'] }}</div></td>
                    <td><strong>{{ $item['reference_code'] }}</strong><br><small>{{ $item['variant'] ?: 'Padrão' }} ({{ $item['revision'] }})</small></td>
                    <td>{{ $item['description'] }}</td>
                    <td>{{ strtoupper($item['shape']) }}<br>{{ $item['dimensions'] }}</td>
                    <td>{{ $item['faces'] }} face(s)<br><strong>{{ $item['quantity'] }} un</strong></td>
                    <td>{{ $item['material'] }}</td>
                    <td>{{ $item['stretch_uf'] ?: '—' }} / {{ $item['point_code'] ?: '—' }}</td>
                    <td>
                        <span class="badge {{ $item['binding_status'] === 'vinculado' ? 'badge-ok' : 'badge-warn' }}">
                            {{ $item['binding_status'] }}
                        </span><br>
                        <small>{{ $item['visual_status'] }}</small>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
