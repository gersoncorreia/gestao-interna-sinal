<?php

namespace App\Http\Controllers;

use App\Models\Mockup;
use App\Models\Order;
use App\Models\Quote;
use App\Services\AuditService;
use Illuminate\Http\Request;

/**
 * Seções 12, 54 e 55 — Portal do Cliente Externo (isolado dos dados internos sensíveis).
 */
class ClientPortalController extends Controller
{
    public function __construct(private readonly AuditService $audit)
    {
    }

    public function showQuote(string $token)
    {
        $quote = Quote::where('public_token', $token)->with(['customer', 'items'])->firstOrFail();

        return view('portal.quote-approval', ['quote' => $quote]);
    }

    public function decideQuote(Request $request, string $token)
    {
        $quote = Quote::where('public_token', $token)->firstOrFail();
        $data = $request->validate([
            'decision' => 'required|in:approve,request_revision,reject',
            'client_name' => 'required|string|min:2|max:120',
            'notes' => 'nullable|string|max:500',
        ]);

        $newStatus = match ($data['decision']) {
            'approve' => 'approved',
            'request_revision' => 'revision_requested',
            'reject' => 'rejected',
        };

        $quote->update([
            'status' => $newStatus,
            'approved_at' => $newStatus === 'approved' ? now() : $quote->approved_at,
            'approved_by_name' => $data['client_name'],
            'approved_ip' => $request->ip(),
            'notes' => $data['notes'] ? trim($quote->notes . "\n[Cliente]: " . $data['notes']) : $quote->notes,
        ]);

        $this->audit->log('portal.quote_decision', 'quotes', $data['decision'], $quote, null, ['status' => $newStatus, 'by' => $data['client_name']], null, null, null, 'client_portal');

        return back()->with('success', 'Sua decisão foi registrada com sucesso! Obrigado.');
    }

    /**
     * Seção 55 — Timeline limpa do pedido para o cliente (sem custos, margens ou dados internos).
     */
    public function trackOrder(string $token)
    {
        $order = Order::where('tracking_token', $token)->with(['customer:id,legal_name,trade_name'])->firstOrFail();

        $steps = [
            ['label' => 'Pedido recebido', 'done' => true],
            ['label' => 'Pagamento confirmado', 'done' => (bool) $order->down_payment_confirmed],
            ['label' => 'Arte aprovada', 'done' => (bool) $order->artwork_approved],
            ['label' => 'Produção', 'done' => in_array($order->status, ['in_production', 'finishing', 'quality_check', 'ready_for_dispatch', 'dispatched', 'in_installation', 'completed'], true)],
            ['label' => 'Acabamento / Qualidade', 'done' => in_array($order->status, ['finishing', 'quality_check', 'ready_for_dispatch', 'dispatched', 'in_installation', 'completed'], true)],
            ['label' => 'Expedição', 'done' => in_array($order->status, ['dispatched', 'in_installation', 'completed'], true)],
            ['label' => 'Entrega / Implantação', 'done' => $order->status === 'completed'],
        ];

        return view('portal.order-tracking', [
            'orderCode' => $order->code,
            'customerName' => $order->customer?->displayName(),
            'statusLabel' => Order::STATUS_LABELS[$order->status] ?? $order->status,
            'dueDate' => $order->due_date?->format('d/m/Y'),
            'steps' => $steps,
        ]);
    }

    /**
     * Seção 20 — Aprovação Digital da Arte com Termo obrigatório de revisão.
     */
    public function showArtwork(string $token)
    {
        $mockup = Mockup::where('public_token', $token)->with('versions')->firstOrFail();

        return view('portal.art-approval', [
            'mockup' => $mockup,
            'latestVersion' => $mockup->versions->first(),
        ]);
    }

    public function decideArtwork(Request $request, string $token)
    {
        $mockup = Mockup::where('public_token', $token)->with(['versions', 'order'])->firstOrFail();
        $data = $request->validate([
            'decision' => 'required|in:approve,request_revision',
            'client_name' => 'required|string|min:2|max:120',
            'accept_terms' => 'nullable|boolean',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($data['decision'] === 'approve' && empty($data['accept_terms'])) {
            return back()->withErrors(['accept_terms' => 'Para aprovar a arte, é obrigatório aceitar o termo de revisão técnica.']);
        }

        $latest = $mockup->versions->first();
        if ($data['decision'] === 'approve') {
            $mockup->update(['status' => 'approved']);
            if ($latest) {
                $latest->update([
                    'status' => 'approved',
                    'client_accepted_terms' => true,
                    'approved_by_name' => $data['client_name'],
                    'approved_at' => now(),
                    'approved_ip' => $request->ip(),
                ]);
            }
            if ($mockup->order) {
                $mockup->order->update(['artwork_approved' => true, 'next_action' => 'Arte aprovada pelo cliente — seguir para pré-impressão']);
            }
        } else {
            $mockup->update(['status' => 'revision_requested']);
            if ($latest) {
                $latest->update(['status' => 'revision_requested', 'notes' => trim(($latest->notes ? $latest->notes . ' | ' : '') . '[Cliente]: ' . ($data['notes'] ?? 'Solicitou ajuste'))]);
            }
        }

        $this->audit->log('portal.art_decision', 'mockups', $data['decision'], $mockup, null, ['status' => $mockup->status, 'by' => $data['client_name']], null, null, null, 'client_portal');

        return back()->with('success', $data['decision'] === 'approve' ? 'Arte aprovada com sucesso! Obrigado.' : 'Solicitação de alteração enviada ao Designer.');
    }
}
