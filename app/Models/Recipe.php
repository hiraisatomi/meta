<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    protected $fillable = [
        'stage_id',
        'title',
        'category',
        'is_handheld',
        'is_freezable',
        'point',
        'caution',
    ];

    protected function casts(): array
    {
        return [
            'is_handheld' => 'boolean',
            'is_freezable' => 'boolean',
        ];
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'recipe_ingredients')
            ->withPivot('amount', 'sort_order')
            ->orderBy('recipe_ingredients.sort_order');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * F-04 食材検索: 食材名の部分一致で絞る。
     * whereHas を使うので、複数食材でヒットしてもレシピは1件に寄る。
     */
    public function scopeWithIngredient(Builder $query, ?string $name): Builder
    {
        return $query->when($name, function (Builder $q) use ($name) {
            $q->whereHas('ingredients', function (Builder $i) use ($name) {
                $i->where('name', 'like', "%{$name}%");
            });
        });
    }

    /** F-05 絞り込み: 主食 / 手づかみ / 冷凍OK */
    public function scopeWithTag(Builder $query, ?string $tag): Builder
    {
        return $query->when($tag, function (Builder $q) use ($tag) {
            match ($tag) {
                '主食' => $q->where('category', '主食'),
                '手づかみ' => $q->where('is_handheld', true),
                '冷凍OK' => $q->where('is_freezable', true),
                default => $q,
            };
        });
    }
}
