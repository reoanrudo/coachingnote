# データベース設計ポリシー（初期）

## 概要
- 詳細は `database_design.md` を参照（ER/カラム/インデックス/シード方針）。
- タイムゾーンはUTCで格納し、表示時に変換。
- IDは原則UUID。日時は `timestamptz`、通貨は `decimal`、可変情報はjsonbは最小限。

### 型方針（目安と例）
- ID: UUID（公開/分散向き）。例: `id UUID PRIMARY KEY DEFAULT gen_random_uuid()`
- 日時: timestamptz（UTC格納）。例: `created_at timestamptz NOT NULL DEFAULT now()`
- 数値: int/bigint（カウント）、decimal(p,s)（金額）。例: `duration_sec int NOT NULL DEFAULT 0`
- 文字列: varchar(N)（制約のある入力）、text（自由入力）。例: `title varchar(200) NOT NULL`
- 状態: enum または varchar+CHECK。増減が多いならマスタ参照。例: `status enum('draft','published','closed') NOT NULL DEFAULT 'draft'`
- JSON: スキーマが頻繁に変わる補助情報のみ。例: `target_filter jsonb NOT NULL`

## 命名規約
- テーブル: snake_case 複数形（例: `chat_messages`）。
- PK: `id`。FK: `<target>_id`。中間は `UNIQUE(parent_id, child_id)` を基本。
- enumは必要に応じてマスタ化し、カラムは `status`/`type` のように意味を明示。

## 外部キー・削除ポリシー
- 重要データ（課題、提出、コメント、監査）は RESTRICT または論理削除を基本。  
- 付随/中間（team_members, taggables, chat_participants）は CASCADE を許容。  
- 任意リンク（related_video_id など）は SET NULL も検討。

### テーブル別の想定（例）
- RESTRICT/論理削除: videos, annotations, assignments, submissions, chat_messages, audit_logs（履歴を残す）
- CASCADE: team_members, chat_participants, taggables（親削除時に紐付けだけ消す）
- SET NULL: notes.video_id, assignments.related_video_id（リンク解除を許可）

## マイグレーション運用
- 依存の少ないマスタ → 親 → 子 → 中間/履歴の順で作成。  
- 循環がある場合は後付けで FK を追加。ロールバックは依存逆順。
- 垂直スライスごとに必要なテーブルだけ追加し、都度 `migrate --seed` で整合を確認する。

## インデックス設計
- PK/FK/UNIQUE は必須。クエリ頻出の WHERE/JOIN/ORDER に単一/複合を追加。  
- 過剰インデックスを避け、選択度の低い単独ブール等は原則付与しない。
- 例1: 動画ごとの注釈を時系列で取得 → `CREATE INDEX idx_annotations_video_ts ON annotations(video_id, timestamp_sec);`
- 例2: 課題×受講者で最新提出を取る → `CREATE INDEX idx_submissions_assignment_student ON submissions(assignment_id, student_user_id, submitted_at DESC);`
 - 例3: リマインダーの対象抽出（未提出者）→ submissions.assignment_id, student_user_id にインデックス

## シード方針
- 固定マスタ（roles/status/tags/templates）はID/コードを固定し、UPSERTでリラン可能に。  
- 開発用サンプル（ユーザー、動画、課題、提出、チャット等）は本番シードと分離。
- 固定UUID例: roles（coach/student/admin）は事前にUUIDを決め、Seeder内でハードコードする。
- UPSERT例（PostgreSQL想定）:
  ```sql
  INSERT INTO roles (id, name)
  VALUES ('00000000-0000-0000-0000-000000000001', 'coach')
  ON CONFLICT (name) DO UPDATE SET name = EXCLUDED.name;
  ```

## 禁止事項と代替手段
- 禁止: 外部キーを貼らずに運用で整合性を担保する。  
  - 代替: 必要なFKを定義し、ON DELETE方針を明示する。
- 禁止: 重要テーブル（assignments, submissions, annotations, audit_logs）の物理削除。  
  - 代替: 論理削除またはRESTRICT、どうしても消す場合はアーカイブ後に削除。
- 禁止: 低選択度カラムに無制限にインデックスを追加。  
  - 代替: クエリ頻度と選択度を確認し、複合インデックスを設計する。
- 禁止: マスタIDをランダムに変えてシードを再投入。  
  - 代替: 固定ID（例: UUID）を定義し、UPSERTでリラン可能にする。

## よくある間違い
- enum値を増やすたびにDBとアプリで不一致が起きる（マスタ化かCHECK制約を検討）。
- `related_video_id` のような任意FKを必須にしてしまい運用が詰まる（NULL許容を検討）。
- `jsonb` に構造化データを詰め込み検索性を損なう（正規化か専用テーブルを優先）。

## テーブル定義（主要カラム抜粋）
- users: id(PK UUID), name, email(UNIQUE), password_hash, role_id(FK roles), status(enum), locale, timezone, created_at, updated_at
- roles: id(PK UUID), name(UNIQUE)
- teams: id(PK), name
- team_members: id(PK), team_id(FK), user_id(FK), UNIQUE(team_id, user_id)
- videos: id(PK), owner_user_id(FK users), title, description, duration_sec, storage_url, thumbnail_url, visibility(enum), file_size, published_at, created_at, updated_at
- annotations: id(PK), video_id(FK), author_user_id(FK), parent_comment_id(FK nullable), annotation_type(enum), body, timestamp_sec, created_at, updated_at
- assignments: id(PK), creator_user_id(FK), related_video_id(FK nullable), title, description, due_at, submission_type(enum), status(enum), created_at, updated_at
- submissions: id(PK), assignment_id(FK), student_user_id(FK), grader_user_id(FK nullable), content_type(enum), content_url/body, status(enum), submitted_at, version_no, created_at, updated_at
- chat_threads: id(PK), created_by_user_id(FK), title, thread_type(enum), last_message_at, created_at, updated_at
- chat_participants: id(PK), thread_id(FK), user_id(FK), UNIQUE(thread_id, user_id)
- chat_messages: id(PK), thread_id(FK), sender_user_id(FK), body, attachment_url/type, read_at, created_at
- notes: id(PK), owner_user_id(FK), video_id(FK nullable), timestamp_sec, title, body, tags(jsonb), is_private, created_at, updated_at
- tags: id(PK), name, category, UNIQUE(category, name)
- taggables: id(PK), tag_id(FK), taggable_type, taggable_id, created_at
- notifications: id(PK), user_id(FK), type, title, body, related_resource_type/id, read_at, created_at
- reminders: id(PK), sender_user_id(FK), target_filter(jsonb), status(enum), sent_at, result_summary, created_at, updated_at
- progress_summaries: id(PK), student_user_id(FK UNIQUE), watch_rate, unread_comments_count, submission_status(enum), created_at, updated_at
- feedback_templates: id(PK), owner_user_id(FK), title, content, created_at, updated_at
- attachments: id(PK), owner_user_id(FK), related_type/id, file_name, mime_type, size, storage_url, signed_url_expire_at, created_at
- audit_logs: id(PK), actor_user_id(FK nullable), action, resource_type/id, payload(jsonb), ip, user_agent, created_at

## シーダー内容（例）
- roles: `coach`, `student`, `admin`（固定UUID推奨）
- users: 各ロールのサンプルユーザー（最低各1〜2件）
- teams / team_members: いくつかのチームとメンバー割当
- tags: スキル/トピックの初期セット（例: communication, planning, review）
- videos: コーチ所有のサンプル動画数本（短尺で可）
- assignments: サンプル課題（video/file/text形式を混在）
- submissions: 上記課題への提出・再提出データ
- annotations: 動画へのコメント/注釈サンプル
- chat_threads / chat_participants / chat_messages: 1:1 とグループの会話ログ
- notes: 動画紐づけ/プライベートのメモサンプル
- feedback_templates / notification_templates: 代表的な文面テンプレ
- reminders: 送信履歴サンプル（target_filterとresult_summaryを含む）
- notifications: 受信通知のサンプル（既読/未読を混在）
- progress_summaries: 視聴率や未読数を持つサンプル行（student_user_idはユニーク）
