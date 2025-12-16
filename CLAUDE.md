# AGENTS ガイドライン（コーチングノート用）

## 目的と範囲
- 本プロジェクトの作業者が従う共通ルール。environment.md / volt-project.md / database.md / project.md を参照し、コード変更と同じPRでルールも更新する。
- 垂直スライスで「実装→テスト→ドキュメント反映」をセットで進め、常に動く状態を保つ。

## 着手前（environment.md / project.md）
- セットアップ順序厳守: `composer install` → `npm install` → `.env` 作成 → `php artisan key:generate` → `php artisan migrate --force` → `npm run build`（または `composer setup`）。
- `.env` コミット禁止。代わりに `.env.example` を更新し、各自 `.env` を作成。
- ポート競合は `--port` で回避（例: 8001/5174）。強行しない。
- テスト失敗時は `php artisan migrate:fresh --seed` 後に `composer test`。
- 破壊的変更（削除/リネーム/物理削除）は合意なしで行わない。最小差分・非ASCIIは理由がある場合のみ。

## 実装（volt-project.md）
- バリデーション省略禁止 → `#[Validate]` または `rules()` を定義してから保存/送信。
- 認可省略禁止 → mount/アクションで `authorize` を必ず呼ぶ。権限のないUIは非表示。
- 重複UI/ロジックのコピペ禁止 → 共有パーシャル/コンポーネントに抽出。
- ミス防止: publicプロパティ肥大、エラーメッセージのハードコード、イベント名衝突（ネームスペース化）。

## DB設計・マイグレーション（database.md）
- FK未設定で運用しない → 必要なFKと ON DELETE 方針を定義。
- assignments / submissions / annotations / audit_logs の物理削除禁止 → 論理削除またはRESTRICT。
- 低選択度へのインデックス乱立禁止 → クエリと選択度を確認し複合で設計。
- enum増減の不一致・jsonb詰め込みすぎ禁止 → マスタ化/チェック制約や正規化を優先。
- シードIDのランダム変更禁止 → 固定UUID＋UPSERTでリラン可能に。

## ドキュメント更新（project.md）
- コード変更のみでドキュメント放置禁止 → project.md / database.md / volt-project.md / environment.md も同PRで更新。
- ルール変更を口頭だけで共有禁止 → 文書に追記し、PRで要約する。
- 主要機能追加時は「主な機能」に1行追記し、PRに更新日を記載。

## 垂直スライス進行の型
- スライスを決める → 実装 → テスト（バリデーション/認可/権限） → ドキュメント更新を1セットで完了。
- 例: スライス1（動画アップ→注釈→返信）、スライス2（課題出題→提出/再提出）、スライス3（チャット＋添付）、スライス4（進捗/リマインダー）。

## OK/NG例
- OK: 競合時に `npm run dev -- --port=5174` へ切替。／NG: ポート競合を無視して起動。
- OK: enum追加時にDB・アプリ両方更新＋マスタ/CHECK整合。／NG: enumだけDBに追加して不整合。
- OK: バリデーション定義後に `save()`。／NG: バリデーションなしで保存/送信。
- OK: assignments を論理削除またはRESTRICT。／NG: assignments を物理削除して履歴を失う。

## チェックリスト
- セットアップ/ポート/テストは environment.md どおりか？
- バリデーション/認可/共通化は volt-project.md に沿っているか？
- FK/削除/インデックス/enum/jsonb は database.md の禁止事項を守ったか？
- 機能・ルール・DB変更を project.md ほかに反映したか？
