<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * F-07 お気に入り登録。
     * 認証なしで始められるよう固定ユーザー（1）として保存する。
     * 認証を付けたら $request->user()->id に差し替える。
     */
    public function store(Request $request, Recipe $recipe): JsonResponse|RedirectResponse
    {
        Favorite::firstOrCreate([
            'recipe_id' => $recipe->id,
            'user_id' => $request->user()?->id ?? 1,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['favorited' => true]);
        }

        return back();
    }

    public function destroy(Request $request, Recipe $recipe): JsonResponse|RedirectResponse
    {
        Favorite::where('recipe_id', $recipe->id)
            ->where('user_id', $request->user()?->id ?? 1)
            ->delete();

        if ($request->wantsJson()) {
            return response()->json(['favorited' => false]);
        }

        return back();
    }
}
