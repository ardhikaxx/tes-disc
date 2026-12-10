<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscQuestionGroup extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'disc_test_version_id',
        'group_number',
        'prompt_text',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'group_number' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(DiscTestVersion::class, 'disc_test_version_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(DiscItem::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(DiscAnswer::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
