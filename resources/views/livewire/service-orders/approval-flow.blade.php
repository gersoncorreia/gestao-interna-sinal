<div class="card-v p-6 border-l-4 border-[#7367F0]">
    <h3 class="text-lg font-bold text-white mb-4">Fluxo de Aprovação</h3>

    <div class="space-y-6">
        @if($os->status === 'Em Criação' || $os->status === 'Aguardando Aprovação da Arte')
        <div class="bg-[#25293c] p-4 rounded-lg">
            <p class="text-sm font-semibold mb-4 text-warning">Aguardando aprovação do Departamento de Arte.</p>

            @if(Auth::user()->profile->name === 'Arte' || Auth::user()->profile->name === 'Administrador' || Auth::user()->profile->name === 'Gerência')
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-[#8692d0] uppercase mb-1">Senha de Aprovação</label>
                    <input wire:model="password" type="password" placeholder="Sua senha..."
                        class="w-full bg-card-dark border border-[#434968] rounded px-3 py-2 text-white outline-none focus:border-[#7367F0]">
                    @error('password') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#8692d0] uppercase mb-1">Observações (Opcional)</label>
                    <textarea wire:model="notes" rows="2" class="w-full bg-card-dark border border-[#434968] rounded px-3 py-2 text-white outline-none focus:border-[#7367F0]"></textarea>
                </div>
                <button wire:click="approveArt" class="btn-primary w-full shadow-lg">Aprovar e Liberar para Produção</button>
            </div>
            @else
            <p class="text-xs italic text-[#8692d0]">Apenas usuários da Arte ou Gerência podem aprovar esta etapa.</p>
            @endif
        </div>
        @endif

        @if($os->status === 'Em Produção')
        <div class="bg-[#25293c] p-4 rounded-lg">
            <p class="text-sm font-semibold mb-4 text-info">A OS está atualmente em fase de Produção.</p>

            @if(Auth::user()->profile->name === 'Produção' || Auth::user()->profile->name === 'Administrador')
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-[#8692d0] uppercase mb-1">Observações de Conclusão</label>
                    <textarea wire:model="notes" rows="2" class="w-full bg-card-dark border border-[#434968] rounded px-3 py-2 text-white outline-none focus:border-[#7367F0]"></textarea>
                </div>
                <button wire:click="finishProduction" class="w-full py-2 bg-success text-white font-bold rounded shadow-lg hover:bg-[#23af62] transition">Finalizar Produção</button>
            </div>
            @else
            <p class="text-xs italic text-[#8692d0]">Apenas usuários da Produção podem atualizar esta etapa.</p>
            @endif
        </div>
        @endif

        @if($os->status === 'Aguardando Aprovação da Gerência')
        <div class="bg-[#25293c] p-4 rounded-lg">
            <p class="text-sm font-semibold mb-4 text-danger">Aguardando aprovação final da Gerência.</p>

            @if(Auth::user()->profile->name === 'Gerência' || Auth::user()->profile->name === 'Administrador')
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-[#8692d0] uppercase mb-1">Senha da Gerência</label>
                    <input wire:model="password" type="password" placeholder="Sua senha..."
                        class="w-full bg-card-dark border border-[#434968] rounded px-3 py-2 text-white outline-none focus:border-[#7367F0]">
                    @error('password') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#8692d0] uppercase mb-1">Observações Finais</label>
                    <textarea wire:model="notes" rows="2" class="w-full bg-card-dark border border-[#434968] rounded px-3 py-2 text-white outline-none focus:border-[#7367F0]"></textarea>
                </div>
                <button wire:click="approveManagement" class="btn-primary w-full bg-[#ea5455] hover:bg-[#d9393a]">Concluir e Finalizar OS</button>
            </div>
            @else
            <p class="text-xs italic text-[#8692d0]">Apenas a Gerência pode finalizar esta OS.</p>
            @endif
        </div>
        @endif

        @if($os->status === 'Concluída')
        <div class="bg-success/10 border border-success p-4 rounded-lg text-center">
            <svg class="w-12 h-12 text-success mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-success font-bold text-lg">Ordem de Serviço Concluída</p>
            <p class="text-xs text-[#8692d0] mt-1">Concluída em {{ $os->completed_at->format('d/m/Y H:i') }}</p>
            <button class="mt-4 px-4 py-2 border border-success text-success text-sm rounded hover:bg-success hover:text-white transition">Gerar PDF para Impressão</button>
        </div>
        @endif
    </div>
</div>