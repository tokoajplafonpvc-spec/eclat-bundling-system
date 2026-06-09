<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itemset extends Model
{
    protected $fillable = [
        'algorithm', 'k_size', 'items', 'support_count',
        'support', 'confidence', 'status', 'generated_at'
    ];

    protected $casts = [
        'items' => 'array',
        'support' => 'decimal:6',
        'confidence' => 'decimal:6',
        'generated_at' => 'datetime',
    ];

    public function scopeByAlgorithm($query, $algorithm)
    {
        return $query->where('algorithm', $algorithm);
    }

    public function scopeByKSize($query, $kSize)
    {
        return $query->where('k_size', $kSize);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeHighSupport($query, $minSupport)
    {
        return $query->where('support', '>=', $minSupport);
    }

    public function getProductNames()
    {
        return Product::whereIn('id', $this->items)->pluck('name')->toArray();
    }

    public function getProductSkus()
    {
        return Product::whereIn('id', $this->items)->pluck('sku')->toArray();
    }
}
