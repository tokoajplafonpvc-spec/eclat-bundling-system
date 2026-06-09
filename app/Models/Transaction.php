<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'transaction_no', 'transaction_date', 'customer_name', 'customer_phone',
        'customer_email', 'total_amount', 'discount', 'tax', 'final_amount',
        'payment_method', 'status', 'notes'
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'total_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'final_amount' => 'decimal:2',
    ];

    protected $appends = ['item_count'];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByDate($query, $startDate, $endDate)
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }

    public function scopeByPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    public function getItemCountAttribute()
    {
        return $this->details()->sum('quantity');
    }

    public function calculateMetrics()
    {
        return [
            'item_count' => $this->item_count,
            'average_price' => $this->total_amount / max($this->item_count, 1),
            'discount_percentage' => ($this->discount / $this->total_amount) * 100 ?? 0,
        ];
    }
}
