# 月齢別 離乳食レシピ集（babyfood-pj）

既存スペース「月齢別 離乳食レシピ集」を題材に、要件定義 → 基本設計 → 詳細設計 → 実装を手を動かしながら追うための学習プロジェクトです。

- 設計ドキュメント: [docs/design-starter.md](docs/design-starter.md)
- 技術構成: PHP / Laravel 12 / JavaScript（Vite）/ MySQL 8

## バージョン選定

Laravel 12（PHP 8.2以上）を基準にしています。理由は、MAMP環境でも動かしやすい安定版で、ドキュメントや事例も豊富だからです。まず自分のPHPバージョンを確認してください。

```bash
php -v
```

- PHP 8.2以上 → このまま進められます
- PHP 8.1以下 → MAMPのPHPバージョンを上げるか、Dockerルート（PHP 8.3入り）を使ってください

## セットアップの考え方

このリポジトリは「実装スケルトン」です。Laravel本体（vendorや設定ファイル一式）は含めていないので、最初に `composer create-project` で土台を作り、その上にこのスケルトンのファイルを上書きコピーして使います。

```bash
# 1. このリポジトリをclone
git clone https://github.com/hiraisatomi/meta.git
cd meta
git switch babyfood-pj

# 2. 別フォルダにLaravel 12の土台を作る
composer create-project laravel/laravel:^12.0 babyfood-app
cd babyfood-app

# 3. スケルトンを上書きコピー（metaフォルダの場所に合わせて調整）
cp -R ../meta/app ../meta/routes ../meta/database ../meta/resources ../meta/tests .
cp ../meta/.env.example ../meta/docker-compose.yml .
cp -R ../meta/docker .
```

注意:

- `composer.json` と `package.json` は参考用です。土台側のものをそのまま使い、上書きしないでください（必要な依存はLaravel 12の土台に含まれています）。
- `routes/web.php` は土台のものを置き換えます。`welcome` ビューは使わなくなります。
- コピー後は `babyfood-app` 側で作業し、必要に応じてその内容をこのリポジトリのブランチへ戻してコミットしてください。

## ルートA: Docker

```bash
cp .env.example .env
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate
docker compose up -d
docker compose exec app php artisan migrate --seed
npm install && npm run build   # ホスト側で実行（Viteのアセット生成）
```

ブラウザで http://localhost:8000 を開きます。MySQLはホストの3307番ポートでも接続できます（DB名 `baby_food` / ユーザー `baby`）。

`.env` はDocker用に `DB_HOST=db`、`DB_PORT=3306` のまま使います（コンテナ内から見た値）。

## ルートB: MAMP

1. MAMPでApacheとMySQLを起動し、phpMyAdminで `baby_food` データベースを作成
2. `.env` をMAMP用に変更（`.env.example` 内のコメント参照）

```dotenv
DB_HOST=127.0.0.1
DB_PORT=8889
DB_DATABASE=baby_food
DB_USERNAME=root
DB_PASSWORD=root
```

3. 依存インストールと初期化

```bash
composer install
cp .env.example .env   # 上記の値に書き換える
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

ブラウザで http://localhost:8000 を開きます。`DB_HOST` は `localhost` ではなく `127.0.0.1` にしてください（ソケット接続になって詰まることがあります）。

## 最初の30分チェックリスト

- [ ] `php -v` でPHP 8.2以上を確認（Dockerルートなら不要）
- [ ] Laravel 12の土台を作り、スケルトンを上書きコピー
- [ ] DockerまたはMAMPでMySQLを起動し、`.env` を合わせる
- [ ] `php artisan migrate --seed` が通る
- [ ] http://localhost:8000 で時期別レシピ一覧が表示される
- [ ] 食材検索（例: 「鮭」）と「献立を決める」が動く
- [ ] `php artisan tinker` で `App\Models\Stage::all()` を見る
- [ ] `php artisan test --filter=RecipeSearchTest` が通る

詰まったら、エラーメッセージ全文と `php -v` / `docker compose ps` の出力を共有してください。

## 機能と対応ファイル

| 機能 | 主なファイル |
|---|---|
| F-01 時期切替 | `app/Http/Controllers/StageController.php` |
| F-02 レシピ一覧 / F-04 食材検索 / F-05 絞り込み | `app/Http/Controllers/RecipeController.php`、`app/Models/Recipe.php` |
| F-03 レシピ詳細 | `resources/views/recipes/show.blade.php` |
| F-06 献立を決める | `app/Http/Controllers/MenuController.php`、`app/Services/MenuSuggestionService.php` |
| F-07 お気に入り | `app/Http/Controllers/FavoriteController.php`、`resources/js/app.js` |

お気に入りは認証なしで始められるよう、固定ユーザー（user_id = 1）として保存します。認証を付けたら `FavoriteController` のユーザーID取得を差し替えてください。
