<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'disc_attempt_id',
        'disc_test_version_id',
        'disc_pattern_id',
        'instrument_version',
        'algorithm_version',
        'has_official_norms',
        'raw_most_scores',
        'raw_least_scores',
        'raw_change_scores',
        'converted_scores',
        'dominant_profile',
        'primary_dimension',
        'secondary_dimension',
        'interpretation_snapshot',
        'scoring_breakdown',
        'computed_at',
    ];

    protected function casts(): array
    {
        return [
            'has_official_norms' => 'boolean',
            'raw_most_scores' => 'array',
            'raw_least_scores' => 'array',
            'raw_change_scores' => 'array',
            'converted_scores' => 'array',
            'interpretation_snapshot' => 'array',
            'scoring_breakdown' => 'array',
            'computed_at' => 'datetime',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(DiscAttempt::class, 'disc_attempt_id');
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(DiscTestVersion::class, 'disc_test_version_id');
    }

    public function pattern(): BelongsTo
    {
        return $this->belongsTo(DiscPattern::class, 'disc_pattern_id');
    }
}
