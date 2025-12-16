# Repository Guidelines（AGENTS）

## 目的と適用範囲
- コーチングノート開発に関わる全員の共通ルール。作業前に必読。
- 変更があればコードと同じPRで `project.md / environment.md / volt-project.md / database.md` も更新する（口頭共有のみは不可）。

## プロジェクト構造
- Laravel 12 + Livewire/Volt。主要ディレクトリ: `app/`（ドメインロジック）、`resources/views/`（Blade/Tailwind）、`database/migrations|seeders/`（スキーマ/初期データ）、`tests/`（PHPUnit/Pest）。
- 画面は Tailwind CDN ベースのカード/2カラムで、動画詳細は「メイン＋比較プレイヤー＋注釈フォーム＋タイムライン」を1ページに収める（詳細は `volt-project.md`）。

## セットアップ・開発・テスト（必須コマンド）
- 初回: `composer install && npm install` → `.env` 作成 → `php artisan key:generate` → `php artisan migrate --seed` → `npm run build`。一括なら `composer setup`。（`.env` をGitに入れない: `environment.md`）
- 開発: `composer dev`（serve + queue + vite）または `npm run dev`。ポート競合時は `--port` で回避（8000/5173が既定）。
- ストレージリンク: `php artisan storage:link`。DBリセット: `php artisan migrate:fresh --seed`。
- テスト: `composer test`（SQLite in-memory設定済み）。失敗時はマイグレーションとシーディングを再実行。

## コーディング/命名・スタイル
- PHPはPSR-12、Bladeは可読性優先。Livewire/Voltは型付きプロパティと `#[Validate]` / `rules()` を必須（省略禁止: `volt-project.md`）。
- 認可を省略しない: ポリシーを用意し、UIでも権限外ボタンを出さない。
- 重複UI/ロジックのコピペ禁止。共通化コンポーネント/パーシャルに寄せる。

## DBとマイグレーション
- すべての関連にFKを貼る。重要テーブル（videos/annotations/assignments/submissions/audit_logs）は物理削除禁止・RESTRICT/論理削除を基本。中間はCASCADE可（`database.md`）。
- インデックス乱立禁止。クエリ頻度と選択度を確認し複合インデックスを設計。
- enum/JSONの不一致や詰め込みを避け、必要ならマスタ化する。

## テストと品質
- 新規/変更機能は最低1本のテスト（バリデーション・認可を含む）。主要フローは垂直スライスで「実装→テスト→ドキュメント更新」まで完了。
- UI変更は主要画面のスクリーンショットまたは挙動説明をPRに添付。

## コミット/PR
- メッセージは意図が分かる動詞で短く（例: `Add video upload policy`）。1PRは1テーマ。
- PRには: 概要、テスト結果、関連チケット、スクショ（UI変更時）、更新したルール/ドキュメントの列挙を含める。
