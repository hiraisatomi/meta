<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RecipeController extends Controller
{
    /** F-02 一覧 / F-04 食材検索 / F-05 絞り込み（全時期横断） */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'ingredient' => ['nullable', 'string', 'max:50'],
            'tag' => ['nullable', 'in:主食,手づかみ,冷凍OK'],
            'stage' => ['nullable', 'exists:stages,code'],
        ]);

        $recipes = Recipe::with(['stage', 'ingredients'])
            ->withIngredient($validated['ingredient'] ?? null)
            ->withTag($validated['tag'] ?? null)
            ->when($validated['stage'] ?? null, function ($q, $code) {
                $q->whereHas('stage', fn ($s) => $s->where('code', $code));
            })
            ->orderBy('stage_id')
            ->orderBy('id')
            ->get();

        $stages = Stage::orderBy('sort_order')->get();
        $stage = isset($validated['stage'])
            ? $stages->firstWhere('code', $validated['stage'])
            : null;

        return view('recipes.index', compact('stages', 'stage', 'recipes'));
    }

    /** F-03 レシピ詳細 */
    public function show(Recipe $recipe): View
    {
        $recipe->load(['stage', 'ingredients']);
        $steps = DB::table('recipe_steps')
            ->where('recipe_id', $recipe->id)
            ->orderBy('sort_order')
            ->pluck('body');

        return view('recipes.show', compact('recipe', 'steps'));
    }
}
