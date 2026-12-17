<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aprovação de Orçamento {{ $quote->code }} — SINAL</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sinal.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-5">
        <div class="flex justify-between items-start">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-400">Proposta Comercial — SINAL</span>
                <h1 class="text-2xl font-black">{{ $quote->code }}-V{{ $quote->current_version }}</h1>
                <p class="text-xs text-zinc-400">{{ $quote->customer?->displayName() }} · Validade: {{ $quote->valid_until?->format('d/m/Y') }}</p>
            </div>
            <div class="text-right">
                <div class="text-xs text-zinc-400">Total</div>
                <div class="text-xl font-black text-emerald-400">R$ {{ number_format((float) $quote->total_amount, 2, ',', '.') }}</div>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="p-3 rounded-lg bg-emerald-500/20 text-emerald-300 text-sm">{{ session('success') }}</div>
        @endif

        <div class="space-y-2 text-xs">
            @foreach ($quote->items as $item)
                <div class="p-3 rounded-lg bg-zinc-950 border border-zinc-800 flex justify-between">
                    <div><strong>{{ $item->reference_code }}</strong> {{ $item->description }} ({{ $item->quantity }} {{ $item->unit }})</div>
                    <div class="font-bold">R$ {{ number_format((float) $item->total_price, 2, ',', '.') }}</div>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('portal.quote.decide', $quote->public_token) }}" class="space-y-3 pt-2 border-t border-zinc-800">
            @csrf
            <input name="client_name" required type="text" placeholder="Seu nome completo para registro da aprovação" class="w-full rounded-lg bg-zinc-950 border border-zinc-700 px-3 py-2 text-sm">
            <textarea name="notes" rows="2" placeholder="Observações ou solicitação de ajuste (opcional)" class="w-full rounded-lg bg-zinc-950 border border-zinc-700 px-3 py-2 text-sm"></textarea>
            <div class="flex flex-wrap gap-2">
                <button name="decision" value="approve" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-bold">APROVAR ORÇAMENTO</button>
                <button name="decision" value="request_revision" class="px-4 py-2 rounded-lg bg-amber-500 text-black text-xs font-bold">SOLICITAR ALTERAÇÃO</button>
                <button name="decision" value="reject" class="px-4 py-2 rounded-lg bg-rose-600 text-white text-xs font-bold">RECUSAR</button>
            </div>
        </form>
    </div>
</body>
</html>
