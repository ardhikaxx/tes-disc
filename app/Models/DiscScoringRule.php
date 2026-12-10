<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscScoringRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'disc_test_version_id',
        'rule_key',
        'rule_name',
        'scoring_mode',
        'compute_change',
        'use_conversion_table',
        'most_weight',
        'least_weight',
        'tie_breaker_order',
        'source_reference',
        'config_json',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'compute_change' => 'boolean',
            'use_conversion_table' => 'boolean',
            'most_weight' => 'float',
            'least_weight' => 'float',
            'tie_breaker_order' => 'array',
            'config_json' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(DiscTestVersion::class, 'disc_test_version_id');
    }
}
