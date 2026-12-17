@extends('layouts.app')

@section('title', '献立を決める | 月齢別 離乳食レシピ集')

@section('content')
    <h2>献立を決める（{{ $stage->name }}）</h2>

    <section class="card">
        <h3>主食</h3>
        <p id="menu-staple">
            @if ($staple)
                <a href="{{ route('recipes.show', $staple) }}">{{ $staple->title }}</a>
            @else
                この時期の主食がまだ登録されていません
            @endif
        </p>
        <h3>おかず</h3>
        <p id="menu-side">
            @if ($side)
                <a href="{{ route('recipes.show', $side) }}">{{ $side->title }}</a>
            @else
                この時期のおかずがまだ登録されていません
            @endif
        </p>
    </section>

    <button type="button" id="menu-reroll"
        data-stage="{{ $stage->code }}"
        data-staple-id="{{ $staple?->id }}"
        data-side-id="{{ $side?->id }}">
        別の組み合わせにする
    </button>

    <p><small>初めての食材が含まれる場合は、午前中に少量から試してください。</small></p>
@endsection
