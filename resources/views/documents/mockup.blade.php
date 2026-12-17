<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>{{ $doc['document_type'] }} — {{ $doc['code'] }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; margin: 20px; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 8px; margin-bottom: 14px; }
        .card { border: 1px solid #d1d5db; padding: 10px; margin-bottom: 10px; border-radius: 4px; }
        .badge { display: inline-block; padding: 2px 6px; font-size: 9px; font-weight: bold; background: #dbeafe; color: #1e40af; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="header">
        <strong>SINAL — {{ $doc['document_type'] }}</strong><br>
        Código: <strong>{{ $doc['code'] }}</strong> — {{ $doc['title'] }} | Situação: <strong>{{ $doc['status'] }}</strong>
    </div>

    <div class="card">
        <strong>Observações Técnicas:</strong><br>
        {{ $doc['technical_notes'] ?: 'Sem observações adicionais.' }}
    </div>

    <h3>Versões Disponíveis para seu Perfil</h3>
    @forelse ($doc['versions'] as $ver)
        <div class="card">
            <span class="badge">{{ $ver['version_code'] }} — {{ strtoupper($ver['status']) }}</span>
            <p>
                Referência: <strong>{{ $ver['reference_code'] ?: '—' }}</strong> |
                Dimensões: <strong>{{ $ver['dimensions'] ?: '—' }}</strong> |
                Aprovação: {{ $ver['approved_at'] ?: 'Pendente' }}
            </p>
            <p>{{ $ver['notes'] ?: '' }}</p>
        </div>
    @empty
        <p>Nenhuma versão liberada disponível para este perfil.</p>
    @endforelse
</body>
</html>
