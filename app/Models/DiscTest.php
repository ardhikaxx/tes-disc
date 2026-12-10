<?php

namespace App\Models;

use App\Enums\VersionStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscTest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'description',
        'instructions_summary',
        'estimated_minutes',
        'is_active',
        'is_public_default',
        'require_email',
        'current_version_id',
    ];

    protected function casts(): array
    {
        return [
            'estimated_minutes' => 'integer',
            'is_active' => 'boolean',
            'is_public_default' => 'boolean',
            'require_email' => 'boolean',
        ];
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DiscTestVersion::class)->orderByDesc('id');
    }

    public function currentVersion(): BelongsTo
    {
        return $this->belongsTo(DiscTestVersion::class, 'current_version_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(DiscAttempt::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function resolveActiveVersion(): ?DiscTestVersion
    {
        if ($this->current_version_id) {
            $version = $this->currentVersion()->first();
            if ($version && $version->status === VersionStatus::Published) {
                return $version;
            }
        }

        return $this->versions()
            ->where('status', VersionStatus::Published->value)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();
    }
}
