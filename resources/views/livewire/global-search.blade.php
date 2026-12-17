<div x-data="{ open: false }"
     @keydown.window.ctrl.k.prevent="open = true; $nextTick(() => $refs.searchInput?.focus())"
     @keydown.window.meta.k.prevent="open = true; $nextTick(() => $refs.searchInput?.focus())"
     @keydown.escape.window="open = false"
     class="relative">

    <button @click="open = true; $nextTick(() => $refs.searchInput?.focus())"
        type="button"
        class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] hover:border-primary/60 text-xs text-[var(--text-muted)] transition">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <span class="hidden sm:inline">Buscar...</span>
        <kbd class="hidden md:inline-block px-1.5 py-0.5 text-[10px] font-mono rounded bg-[var(--bg-card)] border border-[var(--border-main)]">Ctrl K</kbd>
    </button>

    <div x-show="open" x-cloak @click.self="open = false"
        class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm flex items-start justify-center pt-20 p-4">
        <div class="w-full max-w-xl bg-[var(--bg-card)] border border-[var(--border-main)] rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-3 border-b border-[var(--border-main)] flex items-center gap-2">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input x-ref="searchInput" wire:model.live.debounce.250ms="query" type="text"
                    placeholder="Buscar cliente, obra, pedido, orçamento ou OS..."
                    class="w-full bg-transparent text-sm text-[var(--text-main)] focus:outline-none">
                <button @click="open = false" class="text-xs text-[var(--text-muted)] px-2 py-1 rounded hover:bg-[var(--bg-main)]">ESC</button>
            </div>
            <div class="max-h-80 overflow-y-auto p-2 space-y-1">
                @forelse ($results as $item)
                    <a href="{{ $item['url'] }}" wire:navigate @click="open = false"
                        class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-[var(--bg-main)] transition text-xs">
                        <span class="font-semibold text-[var(--text-main)]">{{ $item['label'] }}</span>
                        <span class="px-2 py-0.5 rounded bg-primary/15 text-primary font-bold text-[10px] uppercase">{{ $item['type'] }}</span>
                    </a>
                @empty
                    <div class="p-6 text-center text-xs text-[var(--text-muted)]">
                        {{ mb_strlen(trim($query)) >= 2 ? 'Nenhum resultado autorizado encontrado.' : 'Digite ao menos 2 caracteres para pesquisar.' }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
