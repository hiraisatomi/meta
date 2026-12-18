<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', '月齢別 離乳食レシピ集')</title>
    @vite('resources/js/app.js')
    <style>
        body { font-family: sans-serif; margin: 0 auto; max-width: 720px; padding: 16px; line-height: 1.6; }
        nav a { margin-right: 12px; }
        .tabs a { display: inline-block; padding: 8px 12px; border: 1px solid #ccc; border-radius: 999px; text-decoration: none; color: inherit; }
        .tabs a.active { background: #ffe9f0; border-color: #e88; }
        .card { border: 1px solid #ddd; border-radius: 12px; padding: 12px 16px; margin: 12px 0; }
        .tag { background: #eef; border-radius: 4px; padding: 0 6px; font-size: 0.85em; }
        button { min-height: 44px; padding: 8px 16px; }
    </style>
</head>
<body>
    <header>
        <h1><a href="{{ route('home') }}">月齢別 離乳食レシピ集</a></h1>
        <nav>
            <a href="{{ route('home') }}">時期別レシピ</a>
            <a href="{{ route('menu.suggest', ['stage' => '7-8']) }}">献立を決める</a>
        </nav>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('recipes.index') }}" method="get" style="margin: 12px 0;">
            <input type="search" name="ingredient" value="{{ old('ingredient', request('ingredient')) }}" placeholder="食材で検索（例: 鮭）" maxlength="50">
            <button type="submit">検索</button>
        </form>
    </header>
    <main>
        @yield('content')
    </main>
    <footer>
        <p><small>目安量は公的ガイドラインに基づく目安です。初めての食材は午前中に少量から試してください。1歳未満にはちみつは与えないでください。</small></p>
    </footer>
</body>
</html>
