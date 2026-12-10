<?php

namespace App\Models;

use App\Enums\VersionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscTestVersion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'disc_test_id',
        'version_number',
        'algorithm_version',
        'scoring_method',
        'expected_group_count',
        'items_per_group',
        'has_official_norms',
        'instrument_source',
        'notes',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'expected_group_count' => 'integer',
            'items_per_group' => 'integer',
            'has_official_norms' => 'boolean',
            'status' => VersionStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(DiscTest::class, 'disc_test_id');
    }

    public function questionGroups(): HasMany
    {
        return $this->hasMany(DiscQuestionGroup::class)
            ->orderBy('sort_order')
            ->orderBy('group_number');
    }

    public function scoringRules(): HasMany
    {
        return $this->hasMany(DiscScoringRule::class);
    }

    public function conversionTables(): HasMany
    {
        return $this->hasMany(DiscConversionTable::class);
    }

    public function patterns(): HasMany
    {
        return $this->hasMany(DiscPattern::class)->orderBy('priority');
    }

    public function interpretations(): HasMany
    {
        return $this->hasMany(DiscInterpretation::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(DiscAttempt::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(DiscResult::class);
    }

    public function isLocked(): bool
    {
        return $this->attempts()->exists();
    }
}
