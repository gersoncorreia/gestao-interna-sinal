<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aprovação Digital de Arte {{ $mockup->code }} — SINAL</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sinal.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#0B0F19] text-[#F1F5F9] min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full bg-[#111827] border border-white/10 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-[#FABB18]">Aprovação Digital de Arte — SINAL</span>
            <h1 class="text-2xl font-display font-bold text-white mt-1">{{ $mockup->code }} — {{ $mockup->title }}</h1>
            <p class="text-xs text-slate-400 mt-1">Situação atual: <strong class="uppercase text-sky-400">{{ $mockup->status }}</strong></p>
        </div>

        @if (session()->has('success'))
            <div class="p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-sm font-semibold">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-3 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs">{{ $errors->first() }}</div>
        @endif

        @if ($latestVersion)
            <div class="p-4 rounded-2xl bg-[#0B0F19] border border-white/10 space-y-3 text-xs">
                <div class="flex justify-between items-center">
                    <span class="font-mono font-bold text-[#FABB18]">Versão em Análise: {{ $latestVersion->version_code }}</span>
                    <span class="text-slate-400">{{ $latestVersion->created_at?->format('d/m/Y H:i') }}</span>
                </div>
                <p class="text-slate-300">{{ $latestVersion->notes }}</p>
                @if ($latestVersion->preview_path)
                    @if (str_ends_with(strtolower($latestVersion->preview_path), '.pdf'))
                        <a href="{{ asset('storage/' . $latestVersion->preview_path) }}" target="_blank" class="inline-block px-4 py-2 rounded-xl bg-white/10 text-[#FABB18] font-bold">Abrir PDF da Arte ↗</a>
                    @else
                        <img src="{{ asset('storage/' . $latestVersion->preview_path) }}" alt="Prova da Arte" class="rounded-xl border border-white/10 max-h-96 mx-auto">
                    @endif
                @endif
            </div>
        @endif

        @if (!in_array($mockup->status, ['approved', 'released_for_production']))
            <form method="POST" action="{{ route('portal.art.decide', $mockup->public_token) }}" class="space-y-4 pt-2 border-t border-white/10 text-xs">
                @csrf
                <input name="client_name" required type="text" placeholder="Seu nome completo *" class="w-full rounded-xl bg-[#0B0F19] border border-white/15 px-3.5 py-2.5 text-sm text-white">

                <label class="flex items-start gap-2.5 p-3.5 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-200 cursor-pointer">
                    <input type="checkbox" name="accept_terms" value="1" class="mt-0.5 rounded">
                    <span>Confirmo que revisei textos, datas, telefones, endereços, nomes, cores, dimensões e demais informações apresentadas nesta arte.</span>
                </label>

                <textarea name="notes" rows="2" placeholder="Caso solicite alteração, descreva exatamente o que ajustar..." class="w-full rounded-xl bg-[#0B0F19] border border-white/15 px-3.5 py-2.5 text-sm text-white"></textarea>

                <div class="flex flex-wrap gap-3">
                    <button name="decision" value="approve" class="px-5 py-3 rounded-xl bg-emerald-600 text-white font-bold text-xs">APROVAR ARTE</button>
                    <button name="decision" value="request_revision" class="px-5 py-3 rounded-xl bg-amber-500 text-[#0B0F19] font-bold text-xs">SOLICITAR ALTERAÇÃO</button>
                </div>
            </form>
        @else
            <div class="p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs">
                ✓ Arte já aprovada e bloqueada contra alterações silenciosas. Qualquer mudança exige abertura de nova revisão.
            </div>
        @endif
    </div>
</body>
</html>
