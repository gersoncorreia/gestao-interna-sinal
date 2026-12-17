<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinancialTransaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'branch_id', 'type', 'code', 'customer_id', 'supplier_id',
        'order_id', 'purchase_order_id', 'cost_center', 'account_plan', 'description',
        'payment_method', 'installment_number', 'installments_total', 'amount',
        'paid_amount', 'due_date', 'paid_at', 'status', 'pix_payload', 'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
