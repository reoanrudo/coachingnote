# データベース設計書（概要）

## テーブル定義

### users
| カラム | 型 | NULL | デフォルト | 説明 |
| --- | --- | --- | --- | --- |
| id | UUID PK | NOT NULL | gen_random_uuid() | ユーザーID |
| name | varchar(100) | NOT NULL |  | 表示名 |
| email | varchar(255) | NOT NULL |  | 一意メール |
| password_hash | varchar(255) | NOT NULL |  | パスワードハッシュ |
| role_id | UUID FK roles | NOT NULL |  | 権限ロール |
| status | enum(active,suspended,deleted) | NOT NULL | active | 状態 |
| locale | varchar(10) | NULL |  | ロケール |
| timezone | varchar(50) | NULL |  | TZ |
| created_at | timestamptz | NOT NULL | now() | 作成日時 |
| updated_at | timestamptz | NOT NULL | now() | 更新日時 |

### roles
| カラム | 型 | NULL | デフォルト | 説明 |
| --- | --- | --- | --- | --- |
| id | UUID PK | NOT NULL | gen_random_uuid() | ロールID |
| name | varchar(50) | NOT NULL |  | ロール名 |

### videos
| カラム | 型 | NULL | デフォルト | 説明 |
| --- | --- | --- | --- | --- |
| id | UUID PK | NOT NULL | gen_random_uuid() | 動画ID |
| owner_user_id | UUID FK users | NOT NULL |  | 所有者 |
| title | varchar(200) | NOT NULL |  | タイトル |
| description | text | NULL |  | 説明 |
| duration_sec | int | NOT NULL | 0 | 長さ(秒) |
| storage_url | text | NOT NULL |  | 保存URL |
| thumbnail_url | text | NULL |  | サムネURL |
| visibility | enum(private,group,public) | NOT NULL | private | 公開範囲 |
| file_size | bigint | NOT NULL | 0 | バイト数 |
| published_at | timestamptz | NULL |  | 公開日時 |
| created_at | timestamptz | NOT NULL | now() | 作成 |
| updated_at | timestamptz | NOT NULL | now() | 更新 |

### annotations
| カラム | 型 | NULL | デフォルト | 説明 |
| --- | --- | --- | --- | --- |
| id | UUID PK | NOT NULL | gen_random_uuid() | 注釈ID |
| video_id | UUID FK videos | NOT NULL |  | 対象動画 |
| author_user_id | UUID FK users | NOT NULL |  | 投稿者 |
| parent_comment_id | UUID FK annotations | NULL |  | スレッド親 |
| annotation_type | enum(text,shape) | NOT NULL | text | 種別 |
| body | text | NOT NULL |  | 内容 |
| timestamp_sec | int | NOT NULL | 0 | 再生位置 |
| created_at | timestamptz | NOT NULL | now() | 作成 |
| updated_at | timestamptz | NOT NULL | now() | 更新 |

### assignments
| カラム | 型 | NULL | デフォルト | 説明 |
| --- | --- | --- | --- | --- |
| id | UUID PK | NOT NULL | gen_random_uuid() | 課題ID |
| creator_user_id | UUID FK users | NOT NULL |  | 作成者 |
| related_video_id | UUID FK videos | NULL |  | 参考動画 |
| title | varchar(200) | NOT NULL |  | タイトル |
| description | text | NULL |  | 説明 |
| due_at | timestamptz | NULL |  | 締切 |
| submission_type | enum(video,file,text) | NOT NULL | video | 提出形式 |
| status | enum(draft,published,closed) | NOT NULL | draft | 状態 |
| created_at | timestamptz | NOT NULL | now() | 作成 |
| updated_at | timestamptz | NOT NULL | now() | 更新 |

### submissions
| カラム | 型 | NULL | デフォルト | 説明 |
| --- | --- | --- | --- | --- |
| id | UUID PK | NOT NULL | gen_random_uuid() | 提出ID |
| assignment_id | UUID FK assignments | NOT NULL |  | 対象課題 |
| student_user_id | UUID FK users | NOT NULL |  | 提出者 |
| grader_user_id | UUID FK users | NULL |  | 採点者 |
| content_type | enum(video,file,text) | NOT NULL |  | 種別 |
| content_url | text | NULL |  | 添付URL |
| body | text | NULL |  | テキスト提出 |
| status | enum(submitted,resubmitted,graded,returned) | NOT NULL | submitted | 状態 |
| submitted_at | timestamptz | NOT NULL | now() | 提出日時 |
| version_no | int | NOT NULL | 1 | 再提出番号 |
| created_at | timestamptz | NOT NULL | now() | 作成 |
| updated_at | timestamptz | NOT NULL | now() | 更新 |

### chat_threads
| カラム | 型 | NULL | デフォルト | 説明 |
| --- | --- | --- | --- | --- |
| id | UUID PK | NOT NULL | gen_random_uuid() | スレッドID |
| created_by_user_id | UUID FK users | NOT NULL |  | 作成者 |
| title | varchar(200) | NULL |  | タイトル |
| thread_type | enum(direct,group) | NOT NULL | direct | 種別 |
| last_message_at | timestamptz | NULL |  | 最終投稿 |
| created_at | timestamptz | NOT NULL | now() | 作成 |
| updated_at | timestamptz | NOT NULL | now() | 更新 |

### chat_messages
| カラム | 型 | NULL | デフォルト | 説明 |
| --- | --- | --- | --- | --- |
| id | UUID PK | NOT NULL | gen_random_uuid() | メッセージID |
| thread_id | UUID FK chat_threads | NOT NULL |  | スレッド |
| sender_user_id | UUID FK users | NOT NULL |  | 送信者 |
| body | text | NULL |  | 本文 |
| attachment_url | text | NULL |  | 添付 |
| attachment_type | varchar(50) | NULL |  | MIMEなど |
| read_at | timestamptz | NULL |  | 既読 |
| created_at | timestamptz | NOT NULL | now() | 作成 |

### notes
| カラム | 型 | NULL | デフォルト | 説明 |
| --- | --- | --- | --- | --- |
| id | UUID PK | NOT NULL | gen_random_uuid() | ノートID |
| owner_user_id | UUID FK users | NOT NULL |  | 所有者 |
| video_id | UUID FK videos | NULL |  | 紐づく動画 |
| timestamp_sec | int | NULL |  | 動画位置 |
| title | varchar(200) | NULL |  | タイトル |
| body | text | NOT NULL |  | 本文 |
| tags | jsonb | NULL |  | タグ |
| is_private | boolean | NOT NULL | true | 公開可否 |
| created_at | timestamptz | NOT NULL | now() | 作成 |
| updated_at | timestamptz | NOT NULL | now() | 更新 |

## インデックス一覧（主なもの）
- users: PK(id), UNIQUE(email), FK(role_id)
- roles: PK(id)
- videos: PK(id), FK(owner_user_id), idx(visibility), idx(owner_user_id, created_at)
- annotations: PK(id), FK(video_id), FK(author_user_id), idx(video_id, timestamp_sec), idx(parent_comment_id)
- assignments: PK(id), FK(creator_user_id), idx(related_video_id), idx(status), idx(due_at)
- submissions: PK(id), FK(assignment_id), FK(student_user_id), idx(assignment_id, student_user_id), idx(status), idx(submitted_at)
- chat_threads: PK(id), FK(created_by_user_id), idx(thread_type), idx(last_message_at)
- chat_messages: PK(id), FK(thread_id), idx(thread_id, created_at), idx(sender_user_id)
- notes: PK(id), FK(owner_user_id), idx(video_id), idx(owner_user_id, created_at), idx(is_private)

## バリデーションルール（例）
- 共通: IDはUUID形式、日時はUTC。必須項目はNOT NULL。enum値は定義済みのみ許容。
- users: emailは形式チェック＋ユニーク。password_hashは空文字不可。
- videos: title必須、duration_sec/file_sizeは0以上。visibilityはenum。
- annotations: body必須、timestamp_secは0以上、annotation_typeはenum。
- assignments: title必須、submission_type・statusはenum、due_atは現在以降を推奨チェック。
- submissions: content_typeはenum、content_urlまたはbodyのどちらか必須、version_noは1以上。
- chat_messages: thread_id/sender_user_id必須、本文か添付のいずれか必須。
- notes: body必須、is_privateはboolean。

## シーダーデータ概要
- roles: coach / student / admin を固定IDで投入。
- users: 動作確認用に各ロール1〜2名ずつ。
- videos: サンプル動画メタ数件（所有者=coach）。
- assignments: サンプル課題（submission_type: video/file/text を各1）。
- submissions: 上記課題に対する提出・再提出サンプル。
- feedback_templates / notification_templates: 代表的なテンプレを数件。
- chat_threads / chat_messages: 1:1 と group のサンプル。
- notes: 動画に紐づくメモを数件（private/public混在）。
