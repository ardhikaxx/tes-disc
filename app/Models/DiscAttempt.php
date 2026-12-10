<?php

namespace App\Models;

use App\Enums\AttemptStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscAttempt extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'attempt_token',
        'disc_test_id',
        'disc_test_version_id',
        'participant_name',
        'participant_email',
        'session_id',
        'ip_address',
        'user_agent',
        'status',
        'current_group_number',
        'instrument_version_snapshot',
        'algorithm_version_snapshot',
        'version_snapshot_json',
        'started_at',
        'submitted_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => AttemptStatus::class,
            'current_group_number' => 'integer',
            'version_snapshot_json' => 'array',
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'attempt_token';
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(DiscTest::class, 'disc_test_id');
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(DiscTestVersion::class, 'disc_test_version_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(DiscAnswer::class);
    }

    public function result(): HasOne
    {
        return $this->hasOne(DiscResult::class);
    }

    public function isInProgress(): bool
    {
        return $this->status === AttemptStatus::InProgress;
    }

    public function isCompleted(): bool
    {
        return $this->status === AttemptStatus::Completed;
    }
}
