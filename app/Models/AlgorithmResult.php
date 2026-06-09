<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlgorithmResult extends Model
{
    protected $table = 'algorithm_results';

    protected $fillable = [
        'algorithm', 'execution_id', 'min_support', 'min_confidence',
        'total_transactions', 'total_items', 'total_itemsets', 'total_rules',
        'execution_time_seconds', 'memory_usage_mb', 'parameters', 'summary_stats',
        'status', 'error_message', 'started_at', 'completed_at'
    ];

    protected $casts = [
        'min_support' => 'decimal:6',
        'min_confidence' => 'decimal:6',
        'execution_time_seconds' => 'decimal:4',
        'parameters' => 'array',
        'summary_stats' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function scopeByAlgorithm($query, $algorithm)
    {
        return $query->where('algorithm', $algorithm);
    }

    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function getDurationInMinutes()
    {
        return round($this->execution_time_seconds / 60, 2);
    }

    public function getEfficiency()
    {
        if ($this->total_itemsets == 0) return 0;
        return round($this->total_itemsets / $this->execution_time_seconds, 2);
    }
}
