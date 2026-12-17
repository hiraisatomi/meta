<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use Illuminate\View\View;

class StageController extends Controller
{
    /** トップ: 時期タブ＋最初の時期のレシピ一覧 */
    public function index(): View
    {
        $stages = Stage::orderBy('sort_order')->get();
        $stage = $stages->first();
        $recipes = $stage?->recipes()->with('ingredients')->get() ?? collect();

        return view('recipes.index', compact('stages', 'stage', 'recipes'));
    }

    /** 時期別ページ（/stages/7-8 のように code で引く） */
    public function show(Stage $stage): View
    {
        $stages = Stage::orderBy('sort_order')->get();
        $recipes = $stage->recipes()->with('ingredients')->get();

        return view('recipes.index', compact('stages', 'stage', 'recipes'));
    }
}
