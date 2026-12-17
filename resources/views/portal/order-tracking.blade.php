<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rastreamento {{ $orderCode }} — SINAL</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sinal.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-5">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-indigo-400">Portal do Cliente — SINAL</span>
            <h1 class="text-2xl font-black mt-1">{{ $orderCode }}</h1>
            <p class="text-xs text-zinc-400">{{ $customerName }} · Status atual: <strong>{{ $statusLabel }}</strong> · Prazo previsto: {{ $dueDate ?: 'A confirmar' }}</p>
        </div>

        <div class="space-y-3">
            @foreach ($steps as $step)
                <div class="flex items-center gap-3 p-3 rounded-lg bg-zinc-950 border border-zinc-800">
                    <span class="text-lg">{{ $step['done'] ? '✅' : '⚪' }}</span>
                    <span class="text-sm font-semibold {{ $step['done'] ? 'text-emerald-400' : 'text-zinc-400' }}">{{ $step['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
