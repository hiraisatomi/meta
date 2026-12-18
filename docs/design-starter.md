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

### 1.6 要件定義の補足（チェックリスト観点の適用）

開発wikiの「要件定義・基本設計チェックリスト」（出典: https://github.com/hiraisatomi/githubtask/issues/3 ）の観点を本プロジェクトに当てはめ、「決まっていること／対象外／将来検討」を判断した結果です。業務システム向けの項目（予算・UAT責任分界など）は、個人学習プロジェクトの規模に読み替えて判断しています。

**目的と成功指標**
- 最重要目的は「今日の離乳食を迷わず決められること」と「設計〜実装の学習」。判断に迷ったらこの2つに立ち返る
- 成功指標の例: 時期を選んでから献立が決まるまで数タップで完結する／食材検索で0件になっても次の行動（時期別一覧への導線）が分かる／ハンズオン手順どおりに環境構築からテスト通過まで再現できる

**用語統一**
| 用語 | 定義 | 使わない表記 |
|---|---|---|
| 時期 | 5〜6か月等の月齢区分（`stages`） | 月齢区分、ステージ（画面表示では使わない） |
| 月齢 | 子どもの月齢そのもの。時期の判定材料 | — |
| レシピ | 1品分の材料・作り方・ポイント | メニュー（1品を指す場合） |
| 献立 | 主食＋おかず等の組み合わせ、または1日分の計画 | メニュー（組み合わせを指す場合） |
| お気に入り | 利用者が保存したレシピ | ブックマーク、保存済み |
- データ項目名は英語スネークケースで統一し、同義の別名（例: `stage_id` と `stage_code` の混在）を作らない。`stages.code` はURL用の識別子としてのみ使う

**優先順位とスコープ再確認**
- Must（F-01〜F-04）が動くまでは Should / Could に着手しない。優先順位は1.3の表が正
- スコープ内: 時期別表示、レシピ詳細、食材検索、絞り込み、献立提案、お気に入りのDB保存、献立メモ出力
- スコープ外: 1.5のとおり。加えて、レシピ投稿・管理画面・通知・帳票/CSV/PDF出力は対象外（献立メモのテキストコピーで代替）
- 将来検討: ぴよログ読み取り連携、認証と複数ユーザー、レシピ管理画面、買い物リスト生成

**非機能要件**
| 観点 | 判断 |
|---|---|
| 性能 | レシピ数十〜数百件規模では特別な対策不要。一覧は全件表示で開始し、件数が増えたらページングを検討 |
| 可用性 | 学習用ローカル環境が主。公開する場合は単一サーバーで十分、冗長化は対象外 |
| セキュリティ | 認証なし開始のため、書き込みはお気に入り登録/解除のみ。CSRF対策と入力バリデーションは必須（2.4参照） |
| バックアップ | レシピ初期データはSeederで再現可能。お気に入りはDBバックアップ対象だが、学習段階では消失を許容 |
| 運用保守 | 依存パッケージの脆弱性確認（`composer audit`）を定期実施。Laravelのセキュリティサポート期限を意識する |

**権限**
- 閲覧者（保護者）: ログインなしで全画面閲覧、お気に入り登録/解除が可能
- 管理者: 管理画面は作らず、Seederとマイグレーションでデータを管理する（開発者本人が兼任）
- 将来認証を入れる場合、お気に入りはユーザー単位に分離する前提で `favorites.user_id` を持たせておく

**例外時のリカバリー**
- DB接続エラー・Seeder未投入で0件表示になるケースを想定し、0件時は「見つかりませんでした＋時期別一覧への導線」を表示して行き止まりにしない
- 運用側のリカバリー手順はハンズオン手順（5章）に集約し、詰まったらエラーメッセージ全文を共有して切り分ける

**外部連携**
- ぴよログ: 書き込みは対象外。読み取り（データフィード）は別途検討中で、連携する場合はAPI呼び出し回数制限（目安1分に1回程度）とフィード有効期限、取得できない場合のフォールバック（手入力の献立で代替）を要件に含める
- その他の外部API連携は対象外。公的ガイドラインの目安量は静的データとしてSeederに持つ

**データライフサイクル**
- レシピ・時期・食材: Seederで登録、修正はSeeder更新＋再投入。削除は原則しない（誤データは修正で対応）
- お気に入り: 利用者が登録/解除。保持期間は無期限、退会概念がないため廃棄ルールは将来検討
- 個人情報: 子どもの名前・誕生日等は保持しない設計。お気に入りと検索履歴のみが利用者データ

**検索・一覧・ソート条件の具体化**
- 食材検索: 部分一致、全時期横断、空入力は全件。最大50文字
- 絞り込み: 主食 / 手づかみ / 冷凍OK のタグ。検索条件とのAND組み合わせ
- 並び順: 時期（`stage_id`）→レシピID順で固定。利用者によるソート変更は対象外
- 一覧表示項目: タイトル、時期、区分、タグ。詳細で材料・作り方・ポイント・安全注意

**運用・マニュアル・移行**
- 運用フロー: 問い合わせ・障害対応は開発者本人が対応。マニュアルは本ドキュメントとREADME、セットアップ資料で代替し、FAQは対象外
- 移行: 既存スペースのレシピ20品が移行元データ。Seederへの転記で移行し、件数と時期別内訳で検証する。切り戻しは「スペース版を使い続ける」で代替可能
- UAT責任分界: 利用者本人が実利用で確認（献立が決められるか）、開発側は環境提供と不具合修正。テストケース表はスプレッドシートで管理する想定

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

### 2.4 基本設計の補足（チェックリスト観点の適用）

1.6と同じく、開発wikiの「要件定義・基本設計チェックリスト」（出典: https://github.com/hiraisatomi/githubtask/issues/3 ）の観点を本プロジェクトに適用した判断です。

**要件との整合・画面遷移**
- F-01〜F-08と画面・ルーティングの対応は2.1/2.3のとおり。未決定事項（ぴよログ読み取り、認証）は将来検討として明示し、現行設計がそれらなしで成立することを確認済み
- 画面遷移: トップ（時期別）→レシピ詳細、検索結果→レシピ詳細、献立提案→レシピ詳細、お気に入り→レシピ詳細。どの画面からも時期別一覧へ戻れる導線を置く
- 対応環境: スマホ優先（片手操作、タップ領域44px以上）、PCブラウザでも崩れない。横スクロールは発生させない
- アクセシビリティ: 見出し階層とリンクテキストで内容が分かるようにする。色だけに依存した状態表示（選択中タブ等）は文字・枠でも区別する

**CRUD図（データの出入り口）**
| テーブル | Create | Read | Update | Delete |
|---|---|---|---|---|
| `stages` | Seeder | 時期タブ・目安表示 | Seeder再投入 | しない |
| `recipes` | Seeder | 一覧・詳細・検索・献立提案 | Seeder再投入 | しない |
| `ingredients` | Seeder | 食材検索・詳細表示 | Seeder再投入 | しない |
| `recipe_ingredients` | Seeder | 詳細の材料表示・検索JOIN | Seeder再投入 | しない |
| `recipe_steps` | Seeder | 詳細の作り方表示 | Seeder再投入 | しない |
| `favorites` | お気に入り登録 | お気に入り一覧・登録状態表示 | なし | お気に入り解除 |
- Readしかないマスタ系データの投入経路はSeederに一本化する。`DatabaseSeeder` が `BabyFoodSeeder` を呼ぶ形にし、`migrate --seed` だけで初期データが入ることを保証する（呼ばれていないと0件表示になる、という実績あり）
- ステータス設計: レシピに公開/下書き等のステータスは持たせない（全件公開）。将来管理画面を作る時点で再検討

**データ型・粒度・命名**
- 主キーは自動採番の `id`（欠番許容）。業務コードは `stages.code` のみで、URLに使う
- 日時は `created_at` / `updated_at` のみ。日付だけの項目は現時点でなし。タイムゾーンは `Asia/Tokyo` に統一
- 文字コードはUTF-8（MySQLは `utf8mb4`）。食材名の半角全角・表記ゆれ（例: 玉ねぎ/たまねぎ）はSeeder投入時に統一し、検索は統一後の表記に対する部分一致とする
- カラム名はスネークケースで統一。真偽値は `is_` 接頭辞（`is_handheld`, `is_freezable`）
- NULL/空文字/0の扱い: 任意項目（`point`, `caution`, `amount`）はNULLで「未設定」を表し、空文字は保存しない。0は数値としての意味がある場合のみ使う
- 削除方針: 物理削除のみ（論理削除は使わない）。`favorites` は解除で物理削除、レシピ削除時は関連行を外部キーのカスケードで消す
- 想定データ量: 時期4件、レシピ数十〜数百件、食材数百件、お気に入りは利用者数×数十件。インデックスは主キー・外部キー・`favorites(recipe_id, user_id)` の一意制約で足り、検索用インデックスは件数が増えてから検討

**バリデーション・エラーメッセージ**
- 入力は検索キーワード、時期コード、タグ、お気に入り対象IDのみ。全てサーバー側でバリデーションする（詳細は3.4）
- エラー表示: 検索0件はエラーではなく空状態として案内を表示。存在しない時期コード・レシピIDは404。バリデーションエラーは入力欄の近くに日本語で表示する
- 画面項目とDB/API項目の対応は、Bladeの変数名をモデル属性名に揃えて追跡可能にする

**排他制御・トランザクション**
- 同時更新の競合はお気に入りの二重登録のみ想定し、一意制約で防ぐ（楽観ロック等の排他制御は対象外）
- トランザクション境界: Seeder投入は1トランザクションで完結させ、途中失敗で中途半端な初期データを残さない。お気に入り登録/解除は単一クエリで完結

**性能**
- 一覧・詳細では `with(['stage', 'ingredients'])` 等のEager LoadingでN+1を避ける
- ページングは現規模では不要。レシピが数百件を超えたら `paginate()` 導入を検討
- キャッシュは使わない（データ量が小さく、更新頻度も低い）。献立提案のランダム抽出は `inRandomOrder()` で十分

**API・外部連携の設計**
- 現時点では画面用ルーティングのみで、公開APIは作らない。お気に入りと献立再抽選の非同期通信は同一オリジンのfetchで、タイムアウト時は通常の画面遷移にフォールバックできる形にする
- 冪等性: お気に入り登録は一意制約により二重送信でも結果が変わらない。解除も同様
- 将来ぴよログ読み取りを連携する場合は、タイムアウト・リトライ回数・取得失敗時の表示（献立提案は手入力前提で継続）を設計に含める

**認証・認可・セキュリティ**
- 認証なし開始のため認可は「全員が閲覧・お気に入り操作可能」。管理操作は画面から行えない（Seeder経由のみ）ことで権限境界を担保する
- CSRF: Laravel標準のトークン検証を使う。XSS: Bladeのエスケープ出力を基本とし、生HTML出力は使わない。SQLインジェクション: Eloquent/クエリビルダのバインドに任せ、生SQLに利用者入力を埋め込まない
- ファイルアップロードは対象外（写真投稿なし）。将来追加する場合はサイズ上限・拡張子・保存先を設計する
- 機密情報: パスワード・トークン・個人情報をログに出さない。`.env` はGit管理外とし、`.gitignore` で除外する

**ログ・監視・バックアップ・バッチ**
- ログはLaravel標準（`storage/logs`）のみ。監査ログ・操作ログは対象外。公開運用する場合はエラーログの確認先と保存期間（ローテーション）を決める
- 監視・アラートは学習段階では対象外。公開する場合は死活監視とエラー通知を最小限入れる
- バックアップ: 初期データはSeederで復元可能。お気に入りを含むDB全体のバックアップは、公開運用時に `mysqldump` 等の手順とリストア確認まで含めて決める
- バッチ処理は現時点でなし。将来追加する場合は多重起動防止（ロック）と再実行時の重複処理回避を設計する

**想定外操作への挙動**
- ブラウザの戻る・更新: GET画面は再表示で同じ内容になる（検索条件はクエリ文字列で保持）
- 二重送信: お気に入りボタン連打でも一意制約で二重登録にならない。送信中はボタン状態で分かるようにする
- 献立再抽選の連打: 毎回新しい組み合わせを返すだけで副作用がないため許容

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
- 実装では `app/Http/Requests/RecipeSearchRequest.php` に集約し、Controllerは `$request->validated()` で検証済みの値だけを受け取る

### 3.5 Laravelの役割分担
- **Controller（`app/Http/Controllers`）**: ルーティング先として最小限。入力を受け取り、Serviceを呼び、レスポンスを返すだけ。業務判断は書かない
- **Http/Requests**: バリデーションと認可（`authorize()`）。入力項目が多い所から切り出す（例: `RecipeSearchRequest`）
- **Service（`app/Services`）**: メインの動作（業務ロジック）。複数のModelを組み合わせる手順はここ（例: `MenuSuggestionService`）
- **Model（`app/Models`）**: Eloquentの関係定義、スコープ、キャストなど「データの形と関係」。クエリの部品を置く場所
- **Repository**: データ取得の窓口を一本化したい場合に検討する。複雑な検索が散らばる、テストで差し替えたい、といった段階で足す。単純なCRUDだけならModel直接で十分
- **View / フロント**: Bladeは表示だけ。CSS/JS（SCSS含む）は `resources/css`、`resources/js` に置き、Viteでビルドして読む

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
