# プロジェクト概要（コーチングノート）

## 目的・指標
- 動画ベースのフィードバックと課題管理を効率化し、コーチ/学習者/関係者のやり取りを滑らかにする。
- 主要指標: 改善アクション数（注釈・返信・再提出）、締切遵守率、視聴完了率。

## 主な機能
- 動画アップロード/再生（タイムスタンプ注釈、倍速/区間リピート）
- 課題作成・提出・再提出、締切リマインダー
- 比較再生（メイン＋比較プレイヤー）、注釈タイムライン
- 通知/リマインダー、プライベートノート

## 技術スタック
- バックエンド: Laravel 12, Livewire/Volt
- フロント: Tailwind（CDN利用）
- テスト: Pest, PHPUnit

## UI指針
- Tailwind CDNのカード＋2カラム構成。動画詳細はメイン＋比較プレイヤー、タイムライン、注釈フォーム/一覧を1画面で表示。課題は提出フォーム・提出一覧・リマインダーをカードで整理。

## 開発フロー
- セットアップ: `composer install`, `.env` → `php artisan key:generate`, `php artisan migrate`, `npm install`, `npm run build`（または `composer setup`）
- 開発サーバー: `composer dev` または `npm run dev`
- テスト: `composer test`
- 変更時はコードと同じPRで project/database/volt/environment/AGENTS を更新し、主要機能変更を「主な機能」に追記。

## 参考ドキュメント
- ルール: `AGENTS.md`, `volt-project.md`, `environment.md`
- DB: `database.md`, `database_design.md`, `migration_design.md`, `entities.md`
- 要件: `requirements.md`, `user_stories.md`
