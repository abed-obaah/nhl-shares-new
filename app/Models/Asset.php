<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Asset extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'asset_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'category_id',
        'name',
        'season',
        'game_date',
        'initial_price',
        'total_shares',
        'shares_available',
        'status',
        'metadata',
    ];

    protected $casts = [
        'game_date' => 'date',
        'initial_price' => 'decimal:8',
        'metadata' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    public function pricingTicks()
    {
        return $this->hasMany(PricingTick::class, 'asset_id')->orderBy('observed_at', 'desc');
    }
}
