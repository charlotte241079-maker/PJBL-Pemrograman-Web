<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IngredientCategory extends Model
{
    protected $fillable = [
        'name',
        'business_type',
        'umkm_id',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class);
    }

    public function scopeDefaultFor($query, string $businessType)
    {
        return $query->where('business_type', $businessType)
            ->whereNull('umkm_id');
    }

    public function scopeCustomFor($query, int $umkmId)
    {
        return $query->where('umkm_id', $umkmId);
    }
}