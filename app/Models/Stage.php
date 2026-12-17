<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stage extends Model
{
    protected $fillable = [
        'code',
        'name',
        'meals_per_day',
        'texture',
        'guideline',
        'daily_flow',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'meals_per_day' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    /** ルーティングでは id ではなく code（例: 7-8）で引く */
    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }
}
