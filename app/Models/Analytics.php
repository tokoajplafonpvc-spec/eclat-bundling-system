<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Analytics extends Model
{
    protected $fillable = [
        'analytics_date', 'metric_type', 'category', 'subcategory',
        'value', 'count', 'average', 'percentage', 'details'
    ];

    protected $casts = [
        'analytics_date' => 'date',
        'value' => 'decimal:2',
        'count' => 'integer',
        'average' => 'decimal:2',
        'percentage' => 'decimal:2',
        'details' => 'array',
    ];

    public function scopeByDate($query, $date)
    {
        return $query->where('analytics_date', $date);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('metric_type', $type);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('analytics_date', [$startDate, $endDate]);
    }
}
