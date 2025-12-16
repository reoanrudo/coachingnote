# マイグレーション設計書

## マイグレーション一覧
| 順序 | マイグレーション名 | テーブル名 | 目的 |
| --- | --- | --- | --- |
| 01 | create_roles | roles | 権限ロールマスタ |
| 02 | create_users | users | ユーザー基盤 |
| 03 | create_teams | teams | チーム/グループ |
| 04 | create_team_members | team_members | チーム-ユーザー中間 |
| 05 | create_videos | videos | 動画メタ |
| 06 | create_annotations | annotations | 動画注釈/コメント |
| 07 | create_assignments | assignments | 課題 |
| 08 | create_submissions | submissions | 課題提出 |
| 09 | create_chat_threads | chat_threads | チャットスレッド |
| 10 | create_chat_participants | chat_participants | スレッド参加者 |
| 11 | create_chat_messages | chat_messages | チャットメッセージ |
| 12 | create_notes | notes | プライベート/動画メモ |
| 13 | create_tags | tags | タグマスタ |
| 14 | create_taggables | taggables | タグ付け中間 |
| 15 | create_notifications | notifications | 通知 |
| 16 | create_reminders | reminders | リマインダー送信履歴 |
| 17 | create_progress_summaries | progress_summaries | 進捗スナップショット |
| 18 | create_feedback_templates | feedback_templates | フィードバックテンプレ |
| 19 | create_attachments | attachments | 添付メタ |
| 20 | create_audit_logs | audit_logs | 監査ログ |

## 各マイグレーションの概要
- 共通: `id UUID PK`, `created_at timestamptz default now()`, `updated_at timestamptz default now()`（ログ系は updated_at 省略可）。
- roles: name (varchar50, UNIQUE)。
- users: name(v100), email(v255 UNIQUE), password_hash(v255), role_id(FK roles), status enum(active/suspended/deleted), locale(v10 NULL), timezone(v50 NULL)。
- teams: name(v100 NOT NULL)。
- team_members: team_id(FK teams), user_id(FK users), UNIQUE(team_id,user_id)。
- videos: owner_user_id(FK users), title(v200), description(text NULL), duration_sec(int, default 0), storage_url(text), thumbnail_url(text NULL), visibility enum(private/group/public), file_size(bigint default 0), published_at(timestamptz NULL)。
- annotations: video_id(FK videos), author_user_id(FK users), parent_comment_id(FK annotations NULL), annotation_type enum(text/shape default text), body(text), timestamp_sec(int default 0)。
- assignments: creator_user_id(FK users), related_video_id(FK videos NULL), title(v200), description(text NULL), due_at(timestamptz NULL), submission_type enum(video/file/text default video), status enum(draft/published/closed default draft)。
- submissions: assignment_id(FK assignments), student_user_id(FK users), grader_user_id(FK users NULL), content_type enum(video/file/text), content_url(text NULL), body(text NULL), status enum(submitted/resubmitted/graded/returned default submitted), submitted_at(timestamptz default now), version_no(int default 1)。
- chat_threads: created_by_user_id(FK users), title(v200 NULL), thread_type enum(direct/group default direct), last_message_at(timestamptz NULL)。
- chat_participants: thread_id(FK chat_threads), user_id(FK users), UNIQUE(thread_id,user_id)。
- chat_messages: thread_id(FK chat_threads), sender_user_id(FK users), body(text NULL), attachment_url(text NULL), attachment_type(v50 NULL), read_at(timestamptz NULL)。
- notes: owner_user_id(FK users), video_id(FK videos NULL), timestamp_sec(int NULL), title(v200 NULL), body(text), tags(jsonb NULL), is_private(boolean default true)。
- tags: name(v100), category(v50 default 'topic'), UNIQUE(category,name)。
- taggables: tag_id(FK tags), taggable_type(v50), taggable_id(UUID), idx(tag_id), idx(taggable_type, taggable_id)。
- notifications: user_id(FK users), type(v50), title(v200), body(text NULL), related_resource_type(v50 NULL), related_resource_id(UUID NULL), read_at(timestamptz NULL)。
- reminders: sender_user_id(FK users), target_filter(jsonb), status enum(pending/sent/failed default pending), sent_at(timestamptz NULL), result_summary(jsonb NULL)。
- progress_summaries: student_user_id(FK users), watch_rate(numeric(5,2) default 0), unread_comments_count(int default 0), submission_status enum(none/pending/submitted/late default none)。
- feedback_templates: owner_user_id(FK users), title(v200), content(text)。
- attachments: owner_user_id(FK users), related_type(v50 NULL), related_id(UUID NULL), file_name(v255), mime_type(v100), size(bigint), storage_url(text), signed_url_expire_at(timestamptz NULL)。
- audit_logs: actor_user_id(FK users NULL), action(v100), resource_type(v50 NULL), resource_id(UUID NULL), payload(jsonb NULL), ip(v50 NULL), user_agent(text NULL), created_atのみ。

## インデックス/外部キー（代表例）
- 全PKに主キーインデックス。全FKにインデックス付与。
- users: UNIQUE(email), idx(role_id)。
- videos: idx(owner_user_id, created_at), idx(visibility)。
- annotations: idx(video_id, timestamp_sec), idx(author_user_id), idx(parent_comment_id)。
- assignments: idx(creator_user_id), idx(related_video_id), idx(status), idx(due_at)。
- submissions: idx(assignment_id, student_user_id), idx(status), idx(submitted_at)。
- chat_threads: idx(created_by_user_id), idx(thread_type), idx(last_message_at)。
- chat_messages: idx(thread_id, created_at), idx(sender_user_id)。
- notes: idx(owner_user_id, created_at), idx(video_id), idx(is_private)。
- taggables: idx(tag_id), idx(taggable_type, taggable_id)。
- notifications: idx(user_id), idx(read_at), idx(created_at)。
- progress_summaries: UNIQUE(student_user_id)。

## 削除制約（推奨方針）
- 履歴系（assignments, submissions, annotations, chat_messages, audit_logs）は RESTRICT もしくは論理削除を基本。
- 中間/付随（team_members, chat_participants, taggables）は CASCADE で紐付きを消してよい。
- 任意参照（related_video_id, video_id on notes）は SET NULL も検討。
- 親の物理削除は原則避け、ユーザー/動画などは論理削除推奨。

## シーダー一覧
| 順序 | シーダー名 | 対象テーブル | 想定件数(目安) |
| --- | --- | --- | --- |
| 01 | RolesSeeder | roles | 3（coach/student/admin） |
| 02 | UsersSeeder | users | 5〜10（各ロールのサンプル） |
| 03 | TeamsSeeder | teams | 2〜3 |
| 04 | TeamMembersSeeder | team_members | 5〜10 |
| 05 | VideosSeeder | videos | 5〜10 |
| 06 | AssignmentsSeeder | assignments | 3〜5 |
| 07 | SubmissionsSeeder | submissions | 5〜10 |
| 08 | AnnotationsSeeder | annotations | 10〜20 |
| 09 | ChatSeeder | chat_threads, chat_participants, chat_messages | threads 3〜5, messages 20〜30 |
| 10 | NotesSeeder | notes | 5〜10 |
| 11 | TagsSeeder | tags | 5〜10 |
| 12 | TaggablesSeeder | taggables | 10〜20 |
| 13 | TemplatesSeeder | feedback_templates | 3〜5 |
| 14 | NotificationsSeeder | notifications | 5〜10 |
| 15 | RemindersSeeder | reminders | 3〜5 |

※ 本番初期データと開発用ダミーは分離し、UPSERT/存在チェックでリラン可能にする。依存関係（親→子）を守って投入する。
