@extends('layouts.app')

@section('title', $recipe->title . ' | 月齢別 離乳食レシピ集')

@section('content')
    <p><a href="{{ route('stages.show', $recipe->stage) }}">← {{ $recipe->stage->name }}の一覧へ</a></p>
    <h2>{{ $recipe->title }}</h2>
    <p>
        <span class="tag">{{ $recipe->category }}</span>
        @if ($recipe->is_handheld) <span class="tag">手づかみ</span> @endif
        @if ($recipe->is_freezable) <span class="tag">冷凍OK</span> @endif
    </p>
    <button type="button" data-favorite="{{ $recipe->id }}" aria-pressed="false">♡ お気に入り</button>

    <h3>材料</h3>
    <ul>
        @foreach ($recipe->ingredients as $ingredient)
            <li>{{ $ingredient->name }} {{ $ingredient->pivot->amount }}</li>
        @endforeach
    </ul>

    <h3>作り方</h3>
    <ol>
        @foreach ($steps as $step)
            <li>{{ $step }}</li>
        @endforeach
    </ol>

    @if ($recipe->point)
        <h3>ポイント</h3>
        <p>{{ $recipe->point }}</p>
    @endif

    @if ($recipe->caution)
        <h3>注意</h3>
        <p>{{ $recipe->caution }}</p>
    @endif
@endsection
