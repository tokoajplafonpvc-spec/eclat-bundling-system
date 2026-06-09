<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationRule extends Model
{
    protected $table = 'association_rules';

    protected $fillable = [
        'algorithm', 'antecedent', 'consequent', 'support', 'confidence',
        'lift', 'leverage', 'conviction', 'strength', 'generated_at', 'is_active'
    ];

    protected $casts = [
        'antecedent' => 'array',
        'consequent' => 'array',
        'support' => 'decimal:6',
        'confidence' => 'decimal:6',
        'lift' => 'decimal:6',
        'leverage' => 'decimal:6',
        'conviction' => 'decimal:6',
        'generated_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function scopeByAlgorithm($query, $algorithm)
    {
        return $query->where('algorithm', $algorithm);
    }

    public function scopeStrong($query)
    {
        return $query->where('strength', 'strong');
    }

    public function scopeHighConfidence($query, $minConfidence = 0.5)
    {
        return $query->where('confidence', '>=', $minConfidence);
    }

    public function scopeHighLift($query, $minLift = 1.5)
    {
        return $query->where('lift', '>=', $minLift);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getAntecedentProducts()
    {
        return Product::whereIn('id', $this->antecedent)->get();
    }

    public function getConsequentProducts()
    {
        return Product::whereIn('id', $this->consequent)->get();
    }

    public function calculateStrength()
    {
        if ($this->confidence >= 0.8) {
            return 'strong';
        } elseif ($this->confidence >= 0.5) {
            return 'medium';
        }
        return 'weak';
    }
}
