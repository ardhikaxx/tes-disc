<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiscPattern extends Model
{
    use HasFactory;

    protected $fillable = [
        'disc_test_version_id',
        'code',
        'name',
        'pattern_type',
        'primary_dimension',
        'secondary_dimension',
        'min_primary_score',
        'min_secondary_score',
        'max_gap',
        'priority',
        'source_reference',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'min_primary_score' => 'float',
            'min_secondary_score' => 'float',
            'max_gap' => 'float',
            'priority' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(DiscTestVersion::class, 'disc_test_version_id');
    }

    public function interpretations(): HasMany
    {
        return $this->hasMany(DiscInterpretation::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
