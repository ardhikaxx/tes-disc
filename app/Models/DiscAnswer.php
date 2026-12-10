<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'disc_attempt_id',
        'disc_question_group_id',
        'most_item_id',
        'least_item_id',
        'answered_at',
    ];

    protected function casts(): array
    {
        return [
            'answered_at' => 'datetime',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(DiscAttempt::class, 'disc_attempt_id');
    }

    public function questionGroup(): BelongsTo
    {
        return $this->belongsTo(DiscQuestionGroup::class, 'disc_question_group_id');
    }

    public function mostItem(): BelongsTo
    {
        return $this->belongsTo(DiscItem::class, 'most_item_id');
    }

    public function leastItem(): BelongsTo
    {
        return $this->belongsTo(DiscItem::class, 'least_item_id');
    }
}
