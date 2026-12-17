<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'branch_id', 'customer_id', 'order_id', 'code', 'name',
        'contract_number', 'current_revision', 'status', 'memorial_notes', 'due_date', 'created_by',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function stretches()
    {
        return $this->hasMany(ProjectStretch::class);
    }

    public function items()
    {
        return $this->hasMany(ProjectItem::class);
    }

    public function imports()
    {
        return $this->hasMany(ProjectImport::class)->latest();
    }

    public function mockups()
    {
        return $this->hasMany(Mockup::class);
    }

    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class);
    }
}
