<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    public const STATUS_LABELS = [
        'pending_review' => 'Em Conferência',
        'awaiting_payment' => 'Aguardando Sinal/Pagamento',
        'in_artwork' => 'Arte em Criação',
        'awaiting_client_approval' => 'Aguardando Aprovação Cliente',
        'prepress' => 'Pré-impressão',
        'ready_for_production' => 'Pronto para Produção',
        'in_production' => 'Em Produção',
        'finishing' => 'Acabamento',
        'quality_check' => 'Controle de Qualidade',
        'ready_for_dispatch' => 'Pronto para Expedição',
        'dispatched' => 'Expedido',
        'in_installation' => 'Em Implantação',
        'completed' => 'Concluído',
        'cancelled' => 'Cancelado',
        'blocked' => 'Bloqueado Gerência',
    ];

    protected $fillable = [
        'company_id', 'branch_id', 'code', 'source_quote_id', 'customer_id',
        'seller_id', 'manager_id', 'status', 'priority',
        'requires_down_payment', 'down_payment_confirmed',
        'requires_artwork_approval', 'artwork_approved',
        'manager_blocked', 'block_reason', 'due_date', 'payment_condition',
        'subtotal_amount', 'discount_amount', 'total_amount', 'total_cost', 'margin_pct',
        'destination_uf', 'destination_city', 'next_action',
        'commercial_notes', 'technical_notes', 'created_by',
    ];

    protected $casts = [
        'requires_down_payment' => 'boolean',
        'down_payment_confirmed' => 'boolean',
        'requires_artwork_approval' => 'boolean',
        'artwork_approved' => 'boolean',
        'manager_blocked' => 'boolean',
        'due_date' => 'date',
        'subtotal_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'margin_pct' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function sourceQuote()
    {
        return $this->belongsTo(Quote::class, 'source_quote_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Seção 90 — Impeditivos automáticos para iniciar produção.
     *
     * @return list<string>
     */
    public function productionBlockers(): array
    {
        $blockers = [];
        if ($this->manager_blocked) {
            $blockers[] = 'Pedido bloqueado pela gerência: ' . ($this->block_reason ?: 'sem justificativa');
        }
        if ($this->requires_down_payment && !$this->down_payment_confirmed) {
            $blockers[] = 'Pagamento/sinal obrigatório ainda não confirmado.';
        }
        if ($this->requires_artwork_approval && !$this->artwork_approved) {
            $blockers[] = 'Arte obrigatória ainda não aprovada.';
        }

        return $blockers;
    }

    public function canStartProduction(): bool
    {
        return empty($this->productionBlockers());
    }
}
