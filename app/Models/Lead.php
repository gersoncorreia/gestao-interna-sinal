<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use SoftDeletes;

    public const STAGES = [
        'novo_lead' => 'Novo Lead',
        'primeiro_contato' => 'Primeiro Contato',
        'briefing' => 'Briefing',
        'orcamento' => 'Orçamento',
        'proposta_enviada' => 'Proposta Enviada',
        'negociacao' => 'Negociação',
        'aguardando_decisao' => 'Aguardando Decisão',
        'ganho' => 'Ganho',
        'perdido' => 'Perdido',
    ];

    protected $fillable = [
        'company_id', 'customer_id', 'owner_id', 'stage', 'origin', 'campaign',
        'name', 'company_name', 'document', 'whatsapp', 'phone', 'email', 'city', 'uf',
        'interest', 'estimated_value', 'probability', 'last_contact_at',
        'next_activity_at', 'next_activity_notes', 'loss_reason',
    ];

    protected $casts = [
        'estimated_value' => 'decimal:2',
        'last_contact_at' => 'datetime',
        'next_activity_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
