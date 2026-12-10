<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiscDimension extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'tagline',
        'color_hex',
        'bg_soft_hex',
        'description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(DiscItem::class);
    }

    public function interpretations(): HasMany
    {
        return $this->hasMany(DiscInterpretation::class);
    }

    public function conversionTables(): HasMany
    {
        return $this->hasMany(DiscConversionTable::class);
    }
}
