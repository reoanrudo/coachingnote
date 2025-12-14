# エンティティ一覧

## マスタデータ
| エンティティ名 | 種類 | 主キー | 説明 |
| --- | --- | --- | --- |
| users | マスタ | id (UUID) | 利用者アカウント。認証情報と基本属性を保持。 |
| roles | マスタ | id (UUID) | 権限ロール（coach/student/adminなど）。 |
| teams / groups | マスタ | id (UUID) | 所属や共有範囲を管理する単位。 |
| tags | マスタ | id (UUID) | スキル/トピック等のラベル。 |
| notification_templates | マスタ | id (UUID) | 通知文面テンプレート。 |
| feedback_templates | マスタ | id (UUID) | フィードバック文面テンプレート。 |
| status_defs | マスタ | id (UUID) | 状態定義（課題/提出/公開状態などをenum化する場合）。 |

## トランザクションデータ
| エンティティ名 | 種類 | 主キー | 説明 |
| --- | --- | --- | --- |
| videos | トランザクション | id (UUID) | 動画コンテンツとメタ情報（タイトル、公開範囲、URL等）。 |
| annotations / comments | トランザクション | id (UUID) | 動画へのタイムスタンプ付き注釈・コメント。 |
| assignments | トランザクション | id (UUID) | 課題（タイトル、説明、締切、提出形式、状態）。 |
| submissions | トランザクション | id (UUID) | 課題提出・再提出の履歴（ステータス、バージョン）。 |
| notifications | トランザクション | id (UUID) | ユーザー向け通知（既読/未読、関連リソース）。 |
| reminders | トランザクション | id (UUID) | リマインダー送信履歴（対象フィルタ、送信結果）。 |
| progress_summaries | トランザクション | id (UUID) | 視聴率・未読数・提出状況などの進捗スナップショット。 |
| chat_threads | トランザクション | id (UUID) | チャットスレッド（1:1/グループ）。 |
| chat_messages | トランザクション | id (UUID) | チャットメッセージ（本文、添付、既読）。 |
| notes | トランザクション | id (UUID) | プライベートメモ・振り返り（動画/タイムスタンプ紐づけ可）。 |
| attachments | トランザクション | id (UUID) | 添付メタ情報（ファイル名、MIME、URL、サイズ）。 |
| audit_logs | トランザクション | id (UUID) | 重要操作の監査ログ。 |
