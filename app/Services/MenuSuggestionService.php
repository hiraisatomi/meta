<?php

namespace App\Services;

use App\Models\Recipe;
use App\Models\Stage;

class MenuSuggestionService
{
    /**
     * F-06 献立を決める: 時期内の主食＋おかずをランダムに1件ずつ選ぶ。
     * 再抽選時は $excludeIds で直前の組み合わせを避ける。
     * 除外すると候補が無くなる場合は、除外なしで選び直す。
     *
     * @param  int[]  $excludeIds
     * @return array{staple: ?Recipe, side: ?Recipe}
     */
    public function suggest(Stage $stage, array $excludeIds = []): array
    {
        return [
            'staple' => $this->pick($stage, '主食', $excludeIds),
            'side' => $this->pick($stage, 'おかず', $excludeIds),
        ];
    }

    /** @param int[] $excludeIds */
    private function pick(Stage $stage, string $category, array $excludeIds): ?Recipe
    {
        $query = $stage->recipes()->where('category', $category);

        if ($excludeIds !== []) {
            $picked = (clone $query)->whereNotIn('id', $excludeIds)
                ->inRandomOrder()
                ->first();

            if ($picked !== null) {
                return $picked;
            }
        }

        return $query->inRandomOrder()->first();
    }
}
