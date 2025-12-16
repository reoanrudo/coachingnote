# 環境セットアップと実行手順

## 前提
- PHP ^8.2, Composer
- Node.js 18+ / npm
- DB: SQLite（デフォルト）または任意のLaravel対応RDB
- 推奨: `php -S` でなく `php artisan serve` を使用

## 初回セットアップ（順番厳守）
1. 依存インストール  
   ```bash
   composer install
   npm install
   ```
2. 環境ファイル作成とキー生成  
   ```bash
   cp .env.example .env   # 未作成の場合のみ
   php artisan key:generate
   ```
3. DB準備とマイグレーション  
   - SQLiteの場合: `mkdir -p database && touch database/database.sqlite`
   - 実行:  
     ```bash
     php artisan migrate --force
     ```
4. アセットビルド  
   ```bash
   npm run build
   ```
5. まとめて実行する場合: `composer setup`（上記を一括で実行）。

## 開発サーバー起動
- フロントのみ: `npm run dev`
- バックエンド＋フロント同時: `composer dev`  
  （php artisan serve / queue:listen / pail / Vite を並列起動）
- 想定ポート: Laravel 8000, Vite 5173（競合時は `--port` で変更）

## よく使うコマンド
- テスト: `composer test`（config:clear → artisan test）
- キャッシュクリア: `php artisan config:clear && php artisan route:clear && php artisan view:clear`
- マイグレーション: `php artisan migrate`, ロールバック: `php artisan migrate:rollback`

## 環境変数のポイント
- `APP_KEY`: `php artisan key:generate` で発行
- `APP_ENV`, `APP_DEBUG`: ローカルは `local`, `true`
- DB系: `DB_CONNECTION`, `DB_DATABASE`（SQLiteならファイルパス）
- アセット: Vite用に `VITE_*` を適宜設定
- サンプル:
  - SQLite: `DB_CONNECTION=sqlite`, `DB_DATABASE=database/database.sqlite`
  - MySQL例: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=app`, `DB_USERNAME=root`, `DB_PASSWORD=`

## トラブルシュート
- ポート競合: 8000/5173 が使用中なら `php artisan serve --port=8001`, `npm run dev -- --port=5174`
- SQLite 権限: `chmod 664 database/database.sqlite` などで書き込み権限を付与
- テスト失敗時: `php artisan migrate:fresh --seed` でDBリセット後に `composer test`
- フロント表示崩れ: Tailwind CDN を使用しているため、オフラインや拡張でブロックされていないか確認

## 禁止事項と代替手段
- 禁止: `.env` をGitにコミットする。  
  - 代替: `.env.example` にキーを追加し、個人の `.env` に設定。
- 禁止: ポート競合を無視して強行起動。  
  - 代替: `--port` オプションでポート変更、または競合プロセスを停止。
- 禁止: ビルド/マイグレーションを行わずに不具合報告。  
  - 代替: `composer setup` または手順に従いセットアップ→再現確認後に報告。

## よくある間違い
- `.env` を作成せずに `php artisan` を実行し、キーエラーになる。
- SQLiteファイルの権限不足でマイグレーションが失敗する。
- Viteポート競合を解消せずにフロントが真っ白になる。
