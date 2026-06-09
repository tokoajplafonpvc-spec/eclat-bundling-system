<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    protected $fillable = [
        'product_id', 'recommended_products', 'confidence_score', 'recommendation_type',
        'expected_frequency', 'expected_revenue', 'potential_margin', 'source',
        'is_active', 'usage_count', 'effectiveness_score'
    ];

    protected $casts = [
        'recommended_products' => 'array',
        'confidence_score' => 'decimal:6',
        'expected_frequency' => 'integer',
        'expected_revenue' => 'decimal:2',
        'potential_margin' => 'decimal:2',
        'is_active' => 'boolean',
        'usage_count' => 'integer',
        'effectiveness_score' => 'decimal:6',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('recommendation_type', $type);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    public function scopeHighConfidence($query, $minConfidence = 0.7)
    {
        return $query->where('confidence_score', '>=', $minConfidence);
    }

    public function getRecommendedProducts()
    {
        return Product::whereIn('id', $this->recommended_products)->get();
    }

    public function recordUsage()
    {
        $this->increment('usage_count');
    }

    public function updateEffectiveness($sold = true)
    {
        $this->increment('usage_count');
        if ($sold) {
            $this->effectiveness_score = min(1, $this->effectiveness_score + 0.05);
        } else {
            $this->effectiveness_score = max(0, $this->effectiveness_score - 0.02);
        }
        $this->save();
    }
}
