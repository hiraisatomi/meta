# 月齢別 離乳食レシピ集 — 設計・実装ハンズオン スターター

既存スペース「月齢別 離乳食レシピ集」を題材に、要件定義 → 基本設計 → 詳細設計 → Laravel/MySQL実装例までを、手を動かしながら追える形に整理したメモです。
GitHubのリポジトリ選択が終わったら、この内容をそのまま `docs/` に置いて、実装を1機能ずつ進められます。

対象の既存機能（スペースで確認済みの範囲）:
- 5〜6か月 / 7〜8か月 / 9〜11か月 / 12〜18か月の4時期切替
- 各時期の回数・固さ・1回当たり目安量・試しやすい食材
- 材料・作り方・ポイント付きレシピ 計20品
- 食材検索、主食 / 手づかみ / 冷凍OKなどの絞り込み
- お気に入り（現状はページを開いている間だけ保持）
- 「献立を決める」ボタン、時期別献立例、1日の流れ（離乳食時刻＋ミルク量目安）
- はちみつ・窒息などの安全上の注意

---

## 1. 要件定義

### 1.1 目的
月齢に合った離乳食レシピを迷わず選べること。特に「今日なに作ろう」を、時期・食材・手間（冷凍OK等）から数タップで決められること。

### 1.2 利用者
- 主利用者: 離乳食を作る保護者（ログインなしで閲覧できる想定から開始）
- 管理者: レシピ・食材・時期マスタを登録/修正する人（初期はSeederで投入し、管理画面は後回し）

### 1.3 機能要件（優先度つき）
| ID | 機能 | 内容 | 優先度 |
|---|---|---|---|
| F-01 | 時期切替 | 4時期を切り替え、目安量・回数・固さ・1日の流れを表示 | Must |
| F-02 | レシピ一覧 | 時期に属するレシピをカード表示（主食/おかず等の区分つき） | Must |
| F-03 | レシピ詳細 | 材料・分量・作り方・ポイント・安全注意を表示 | Must |
| F-04 | 食材検索 | 食材名の部分一致で全時期横断検索 | Must |
| F-05 | 絞り込み | 主食 / 手づかみ / 冷凍OK などのタグで絞る | Should |
| F-06 | 献立を決める | 時期内の主食＋おかずをランダム提案。再抽選可 | Should |
| F-07 | お気に入り | レシピをお気に入り登録。現状の「開いている間だけ」をDB保存に改善するのが学習ポイント | Should |
| F-08 | 献立メモ出力 | 決めた献立を、ぴよログのメモに貼れるテキスト形式でコピー | Could |

### 1.4 非機能要件・制約
- スマホで片手操作できること（キッチン利用想定、タップ領域を大きく）
- 医療・栄養の断定をしない。目安量は公的ガイドライン準拠である旨と出典を表示
- 初めての食材は午前中に少量から、という注意を詳細画面で常時表示
- レシピデータはSeederで再現可能にし、環境を変えても同じ初期データになること

### 1.5 スコープ外（最初はやらない）
- ぴよログへの書き込み連携（読み取りも別途検討中）
- 写真投稿、SNS連携、他ユーザーとの共有
- 栄養計算の自動化

---

## 2. 基本設計

### 2.1 画面一覧
| 画面 | URL例 | 主な表示 |
|---|---|---|
| トップ（時期別） | `/` | 時期タブ、目安量、1日の流れ、レシピ一覧 |
| レシピ詳細 | `/recipes/{id}` | 材料・作り方・ポイント・安全注意 |
| 検索結果 | `/recipes?ingredient=鮭` | 全時期横断のヒット一覧 |
| 献立提案 | `/menu?stage=7-8` | 主食＋おかずの組み合わせ、再抽選ボタン |
| お気に入り | `/favorites` | お気に入り一覧 |

### 2.2 テーブル設計（概要）
- `stages`（時期）: id, code（`5-6`等）, name（ゴックン期等）, meals_per_day, texture（固さ）, guideline（目安量テキスト）, daily_flow（1日の流れテキスト）
- `recipes`（レシピ）: id, stage_id, title, category（主食/おかず/デザート等）, is_handheld, is_freezable, point, caution
- `ingredients`（食材）: id, name
- `recipe_ingredients`（中間）: recipe_id, ingredient_id, amount（分量テキスト）, sort_order
- `recipe_steps`（作り方）: recipe_id, sort_order, body
- `favorites`（お気に入り）: id, recipe_id, user_id（nullableから開始してもよい）, created_at

ポイント: 材料と作り方を `recipes` のテキストカラムに押し込めず分けることで、食材検索（F-04）がJOINで書けるようになります。ここがSQL学び直しの核です。

### 2.3 API / ルーティング（Laravel想定）
```php
Route::get('/', [StageController::class, 'index']);          // 時期一覧＋初期表示
Route::get('/stages/{stage:code}', [StageController::class, 'show']);
Route::get('/recipes', [RecipeController::class, 'index']);  // ?ingredient= &tag=
Route::get('/recipes/{recipe}', [RecipeController::class, 'show']);
Route::get('/menu', [MenuController::class, 'suggest']);     // ?stage=7-8
Route::post('/recipes/{recipe}/favorite', [FavoriteController::class, 'store']);
Route::delete('/recipes/{recipe}/favorite', [FavoriteController::class, 'destroy']);
```

---

## 3. 詳細設計

### 3.1 食材検索（F-04）
- 入力: `ingredient`（部分一致、空なら全件）
- 処理: `recipes` → `recipe_ingredients` → `ingredients` をJOINし、`ingredients.name LIKE %入力%`
- 同じレシピが複数食材でヒットしても1件に寄せる（`distinct` または `whereHas`）
- 0件時は「見つかりませんでした＋時期別一覧への導線」を表示

### 3.2 献立を決める（F-06）
- 入力: 時期コード
- 処理: その時期の `category=主食` から1件、`category=おかず` から1件をランダム抽出
- 注意表示: 初めての食材が含まれる場合は「午前中に少量から」を添える
- 再抽選時は直前と同じ組み合わせを避ける（除外IDをクエリで渡す）

### 3.3 お気に入り（F-07）
- 現状スペースの弱点（リロードで消える）を、DB保存で直す題材
- 二重登録防止: `favorites(recipe_id, user_id)` にユニーク制約
- 未ログイン運用から始める場合は、まず固定ユーザー1人分として実装し、認証は後付けで差し替える

### 3.4 バリデーション例
- `stage` は `stages.code` に存在する値のみ（`exists:stages,code`）
- `ingredient` は最大50文字、記号のみの入力は0件として扱う

---

## 4. 実装例（抜粋）

### 4.1 マイグレーション例
```php
Schema::create('recipes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('stage_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->string('category'); // 主食 / おかず / デザート
    $table->boolean('is_handheld')->default(false);
    $table->boolean('is_freezable')->default(false);
    $table->text('point')->nullable();
    $table->text('caution')->nullable();
    $table->timestamps();
});

Schema::create('recipe_ingredients', function (Blueprint $table) {
    $table->foreignId('recipe_id')->constrained()->cascadeOnDelete();
    $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
    $table->string('amount')->nullable();
    $table->unsignedInteger('sort_order')->default(0);
    $table->primary(['recipe_id', 'ingredient_id']);
});
```

### 4.2 モデルと検索クエリ
```php
// Recipe.php
public function stage() { return $this->belongsTo(Stage::class); }
public function ingredients() {
    return $this->belongsToMany(Ingredient::class)
        ->withPivot('amount', 'sort_order')
        ->orderBy('recipe_ingredients.sort_order');
}
public function scopeWithIngredient($query, ?string $name) {
    return $query->when($name, fn ($q) =>
        $q->whereHas('ingredients', fn ($i) =>
            $i->where('name', 'like', "%{$name}%")));
}
```

同じことを生SQLで書くと（SQL練習用）:
```sql
SELECT DISTINCT r.id, r.title, s.name AS stage_name
FROM recipes r
JOIN stages s ON s.id = r.stage_id
JOIN recipe_ingredients ri ON ri.recipe_id = r.id
JOIN ingredients i ON i.id = ri.ingredient_id
WHERE i.name LIKE '%鮭%'
ORDER BY s.id, r.id;
```

### 4.3 献立提案
```php
public function suggest(Request $request) {
    $validated = $request->validate(['stage' => ['required', 'exists:stages,code']]);
    $stage = Stage::where('code', $validated['stage'])->firstOrFail();
    $staple = $stage->recipes()->where('category', '主食')->inRandomOrder()->first();
    $side   = $stage->recipes()->where('category', 'おかず')->inRandomOrder()->first();
    return view('menu.suggest', compact('stage', 'staple', 'side'));
}
```

---

## 5. ローカル環境ハンズオン（あなたのPC側）

直接操作はできないので、「私がコード/手順を渡す → あなたがiTerm/VS Codeで実行 → 結果やエラーを貼ってもらう → 一緒に直す」が基本形です。GitHubを挟むとこの受け渡しが一番楽になります。

### ルートA: Docker（おすすめ。環境差分が少ない）
`docker-compose.yml` の最小例:
```yaml
services:
  app:
    build: .
    volumes: [".:/var/www/html"]
    ports: ["8000:8000"]
    command: php artisan serve --host=0.0.0.0 --port=8000
    depends_on: [db]
  db:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: baby_food
      MYSQL_USER: baby
      MYSQL_PASSWORD: secret
      MYSQL_ROOT_PASSWORD: rootsecret
    ports: ["3307:3306"]
    volumes: ["db-data:/var/lib/mysql"]
volumes:
  db-data:
```
`.env` は `DB_HOST=db`, `DB_PORT=3306`（コンテナ内から見た値）。

### ルートB: MAMP
- MAMPのMySQLポート（初期値8889のことが多い）と、phpMyAdminで作ったDB名を `.env` の `DB_PORT` / `DB_DATABASE` に合わせる
- `DB_HOST=127.0.0.1`（`localhost` だとソケット接続になりがちで、ここが詰まりポイント）

### 最初の30分でやること
1. GitHubに空リポジトリを作り、iTermで `git clone` → VS Codeで開く
2. `composer create-project laravel/laravel .`（または既存プロジェクトに寄せる）
3. ルートA/BどちらかでMySQLを起動し、`.env` を合わせる
4. `php artisan migrate` が通ることを確認（まずここまででOK）
5. `stages` テーブルだけ作ってSeederで4時期を投入し、`php artisan tinker` で `Stage::all()` を見る
6. スプレッドシートにテストケース表を作る（列: ID / 機能 / 手順 / 期待結果 / 結果）。F-01〜F-06で各2〜3件から

詰まったら、エラーメッセージ全文と `php -v` / `docker compose ps` の出力を貼ってください。そこから一緒に切り分けます。

---

## 6. 次の進め方（選択肢）
1. GitHubのリポジトリ選択が終わったら、この文書と実装スケルトン（マイグレーション＋モデル＋Seeder）をリポジトリに入れて、cloneから始める
2. 先に勉強スペースへケーススタディとして追加し、読んでから実装に入る
3. 設計書ドキュメントとして整形し、スプレッドシートのテストケース表とセットにする
