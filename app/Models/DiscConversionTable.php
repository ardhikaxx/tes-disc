<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscConversionTable extends Model
{
    use HasFactory;

    protected $fillable = [
        'disc_test_version_id',
        'disc_dimension_id',
        'graph_type',
        'raw_score',
        'converted_score',
        'band_label',
        'source_reference',
    ];

    protected function casts(): array
    {
        return [
            'raw_score' => 'integer',
            'converted_score' => 'float',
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
}
