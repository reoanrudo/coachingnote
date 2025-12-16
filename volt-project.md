# Volt/Livewire プロジェクト方針

## ディレクトリと命名
- コンポーネントは `app/Livewire/<Feature>/<Name>.php` と `resources/views/livewire/<feature>/<name>.blade.php` を1対1で配置する。
- クラス/ファイルは StudlyCase、ディレクトリはケバブ/スネークいずれかで統一（例: `Assignments/Create` ↔ `assignments/create`）。
- 共有UIはパーシャル化し、同じHTML/ロジックを重複させない。

## ステートとバリデーション
- プロパティは型指定を必須とし、publicは必要最小限にする。
- バリデーション方針:
  - 単純な必須/型チェック: `#[Validate]` を使う。
  - 条件分岐が多い場合: `rules()` でまとめる。メッセージは `messages()` または翻訳キーに集約。
- OK例: `#[Validate('required|string|max:200')] public string $title;`
- NG例: フォーム入力に対してバリデーションなしで `save()` を呼ぶ。

## アクション/イベント
- メソッド名は意図が分かる動詞で（例: `save`, `publishAssignment`, `sendReminder`）。
- emit/listen はイベント名を定数化するか、衝突しない命名にする。
- 長い処理はジョブ/サービス層へ委譲し、コンポーネントを薄く保つ。
- 垂直スライスで動く単位を優先し、完成後に共通化・リファクタする。
- 認可とリマインダー: 課題/提出/注釈/リマインダー送信でも `authorize` を必ず呼ぶ（コーチ/Adminのみ送信）。
- UI方針: Tailwind CDNのシンプルなカード/2カラム構成を維持。動画詳細はメイン＋比較プレイヤー、注釈フォーム、注釈一覧、タイムラインを1画面に収める。課題は提出フォーム・提出一覧・リマインダーをカードで整理する。

## 認可/ミドルウェア
- ポリシー/ゲートで権限チェックし、コンポーネント内で `authorize` を必ず呼ぶ。
- UIも権限に応じてボタン/リンクを非表示にする。
- 例: `public function mount(Video $video) { $this->authorize('update', $video); }`

## フロントエンドとVite
- アセットエントリは `vite.config.js` 経由。不要なグローバルを避け、スコープを限定。
- Tailwindはユーティリティ優先。共通スタイルはレイアウト/パーシャルで管理。

## テスト
- Livewireテストは Pest で主要フローをカバー（レンダリング、バリデーション、権限、イベント発火）。
- コンポーネントのプロップ/イベントをテストし、ビジネスロジックはサービス層の単体テストへ分離。
- サンプル（Pest）:
  ```php
  it('validates title', function () {
      Livewire::test(\App\Livewire\Assignments\Create::class)
          ->set('title', '')
          ->call('save')
          ->assertHasErrors(['title' => 'required']);
  });
  ```

## 禁止事項と代替手段
- 禁止: バリデーションなしで保存/送信する。  
  - 代替: `#[Validate]` または `rules()` を必ず定義してから `save()` を呼ぶ。
- 禁止: 権限チェックを省略してデータ更新する。  
  - 代替: `authorize` を mount/アクション前に呼び出す。
- 禁止: 重複するUI/ロジックを各コンポーネントにコピペ。  
  - 代替: 共有パーシャル/コンポーネントに切り出す。

## よくある間違い
- `public` プロパティを増やしすぎて不要な再レンダリングが発生する。
- エラーメッセージをハードコードし、翻訳/再利用できない。
- イベント名が衝突し、意図しないリスナーが動く（名前をネームスペース化する）。
