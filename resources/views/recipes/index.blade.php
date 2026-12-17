@extends('layouts.app')

@section('content')
    <div class="tabs">
        @foreach ($stages as $s)
            <a href="{{ route('stages.show', $s) }}" @class(['active' => $stage && $stage->id === $s->id])>
                {{ $s->name }}
            </a>
        @endforeach
    </div>

    @if ($stage)
        <section class="card">
            <h2>{{ $stage->name }}</h2>
            <p>1日{{ $stage->meals_per_day }}回食 ／ 固さ: {{ $stage->texture }}</p>
            <p>目安量: {{ $stage->guideline }}</p>
            <p>1日の流れ: {{ $stage->daily_flow }}</p>
            <p><a href="{{ route('menu.suggest', ['stage' => $stage->code]) }}">この時期の献立を決める</a></p>
        </section>
    @endif

    <p>
        絞り込み:
        @foreach (['主食', '手づかみ', '冷凍OK'] as $tag)
            <a href="{{ route('recipes.index', array_merge(request()->query(), ['tag' => $tag])) }}">{{ $tag }}</a>
        @endforeach
    </p>

    @forelse ($recipes as $recipe)
        <article class="card">
            <h3>
                <a href="{{ route('recipes.show', $recipe) }}">{{ $recipe->title }}</a>
                <span class="tag">{{ $recipe->category }}</span>
                @if ($recipe->is_handheld) <span class="tag">手づかみ</span> @endif
                @if ($recipe->is_freezable) <span class="tag">冷凍OK</span> @endif
            </h3>
            <p>{{ $recipe->stage->name }} ／ 材料: {{ $recipe->ingredients->pluck('name')->join('・') }}</p>
            <button type="button" data-favorite="{{ $recipe->id }}" aria-pressed="false">♡ お気に入り</button>
        </article>
    @empty
        <p>見つかりませんでした。<a href="{{ route('home') }}">時期別一覧に戻る</a></p>
    @endforelse
@endsection
