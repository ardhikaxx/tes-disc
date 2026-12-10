<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscInterpretation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'disc_test_version_id',
        'disc_dimension_id',
        'disc_pattern_id',
        'interpretation_type',
        'score_band',
        'min_score',
        'max_score',
        'title',
        'summary',
        'decision_making',
        'communication_style',
        'work_environment',
        'strengths',
        'challenges',
        'development_advice',
        'source_reference',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'min_score' => 'float',
            'max_score' => 'float',
            'strengths' => 'array',
            'challenges' => 'array',
            'development_advice' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(DiscTestVersion::class, 'disc_test_version_id');
    }

    public function dimension(): BelongsTo
    {
        return $this->belongsTo(DiscDimension::class, 'disc_dimension_id');
    }

    public function pattern(): BelongsTo
    {
        return $this->belongsTo(DiscPattern::class, 'disc_pattern_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
