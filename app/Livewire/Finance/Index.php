<?php

namespace App\Livewire\Finance;

use App\Models\Commission;
use App\Models\FinancialTransaction;
use App\Services\FinanceAndBiService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $activeTab = 'contas'; // contas, dre, abc, comissoes

    public string $newType = 'receivable';
    public string $newDescription = '';
    public float $newAmount = 0;
    public string $newMethod = 'pix';

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('reports.financial.view')) {
            abort(403, 'Módulo Financeiro e BI restrito à Diretoria e Gerência (Seção 110).');
        }
    }

    public function createTx(FinanceAndBiService $fin): void
    {
        if (!Auth::user()->hasPermission('financial.confirm_payment')) {
            abort(403, 'Apenas proprietário ou financeiro autorizado pode lançar movimentações.');
        }

        $this->validate([
            'newDescription' => 'required|string|min:3|max:180',
            'newAmount' => 'required|numeric|min:0.01',
        ]);

        $tx = $fin->createTransaction([
            'type' => $this->newType,
            'description' => $this->newDescription,
            'amount' => $this->newAmount,
            'payment_method' => $this->newMethod,
        ], Auth::user());

        $this->reset(['newDescription', 'newAmount']);
        session()->flash('success', "Lançamento {$tx->code} criado." . ($tx->pix_payload ? ' Código PIX Copia e Cola gerado.' : ''));
    }

    public function markAsPaid(int $txId, FinanceAndBiService $fin): void
    {
        $tx = FinancialTransaction::where('company_id', Auth::user()->company_id)->findOrFail($txId);
        $remaining = max(0, (float) $tx->amount - (float) $tx->paid_amount);
        $fin->confirmPayment($tx, $remaining, Auth::user());
        session()->flash('success', "Baixa financeira confirmada para {$tx->code}.");
    }

    public function render(FinanceAndBiService $fin)
    {
        $user = Auth::user();
        $companyId = $user->company_id;

        return view('livewire.finance.index', [
            'transactions' => FinancialTransaction::where('company_id', $companyId)->with(['customer', 'supplier'])->latest()->get(),
            'commissions' => Commission::where('company_id', $companyId)->with(['seller', 'order'])->latest()->get(),
            'dre' => $fin->buildDreSummary($companyId),
            'abc' => $fin->buildAbcCurve($companyId),
            'canWriteFinance' => $user->hasPermission('financial.confirm_payment'),
        ]);
    }
}
