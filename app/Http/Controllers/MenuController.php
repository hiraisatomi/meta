<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Services\MenuSuggestionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    /** F-06 献立を決める（ビュー表示と再抽選用JSONの両対応） */
    public function suggest(Request $request, MenuSuggestionService $service): View|JsonResponse
    {
        $validated = $request->validate([
            'stage' => ['required', 'exists:stages,code'],
            'exclude_ids' => ['nullable', 'array'],
            'exclude_ids.*' => ['integer'],
        ]);

        $stage = Stage::where('code', $validated['stage'])->firstOrFail();
        $menu = $service->suggest($stage, $validated['exclude_ids'] ?? []);

        if ($request->wantsJson()) {
            return response()->json([
                'stage' => $stage->code,
                'staple' => $menu['staple']?->only(['id', 'title', 'category']),
                'side' => $menu['side']?->only(['id', 'title', 'category']),
            ]);
        }

        return view('menu.suggest', [
            'stage' => $stage,
            'staple' => $menu['staple'],
            'side' => $menu['side'],
        ]);
    }
}
