<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'disc_question_group_id',
        'disc_dimension_id',
        'least_dimension_id',
        'item_code',
        'statement_text',
        'weight',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'float',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function questionGroup(): BelongsTo
    {
        return $this->belongsTo(DiscQuestionGroup::class, 'disc_question_group_id');
    }

    public function dimension(): BelongsTo
    {
        return $this->belongsTo(DiscDimension::class, 'disc_dimension_id');
    }

    public function leastDimension(): BelongsTo
    {
        return $this->belongsTo(DiscDimension::class, 'least_dimension_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
