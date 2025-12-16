<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>課題詳細</title>
    <link rel="stylesheet" href="https://unpkg.com/tailwindcss@3.4.1/dist/tailwind.min.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-500 to-purple-600 p-6">
    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-4 flex justify-between items-center">
            <div>
                <div class="text-sm opacity-90">課題</div>
                <h1 class="text-2xl font-bold">{{ $assignment->title }}</h1>
                @if($assignment->due_at)
                    <p class="text-sm opacity-90">締切: {{ $assignment->due_at->format('Y-m-d H:i') }}</p>
                @endif
            </div>
            <div class="text-sm">
                @auth
                    ようこそ、{{ auth()->user()->name }} さん
                @endauth
            </div>
        </div>

        @if (session('status'))
            <div class="px-6 py-3 bg-green-50 text-green-700">{{ session('status') }}</div>
        @endif

        <div class="p-6 grid md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div class="bg-gray-50 rounded-xl p-4">
                    <h3 class="text-lg font-semibold mb-2">課題概要</h3>
                    <p class="text-gray-700">{{ $assignment->description }}</p>
                </div>

                <div class="bg-white border rounded-xl p-4 shadow-sm">
                    <h3 class="text-lg font-semibold mb-3">提出</h3>
                    <form action="{{ route('assignments.submit', $assignment) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="hidden" name="content_type" value="{{ $assignment->submission_type }}">
                        @if(in_array($assignment->submission_type, ['video','file']))
                            <div>
                                <label class="block text-sm font-medium mb-1">ファイル</label>
                                <input type="file" name="file" class="w-full border rounded px-3 py-2">
                                @error('file') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        @endif
                        <div>
                            <label class="block text-sm font-medium mb-1">{{ $assignment->submission_type === 'text' ? '本文' : 'メモ（任意）' }}</label>
                            <textarea name="body" class="w-full border rounded px-3 py-2" rows="3">{{ old('body') }}</textarea>
                            @error('body') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        @error('file_required') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">提出する</button>
                    </form>
                </div>
            </div>

            <div class="space-y-4">
                <div class="bg-white border rounded-xl p-4 shadow-sm">
                    <h3 class="text-lg font-semibold mb-3">提出一覧</h3>
                    <div class="space-y-3 max-h-[400px] overflow-y-auto">
                        @forelse ($submissions as $submission)
                            <div class="border rounded-lg px-3 py-2">
                                <div class="text-sm text-gray-600 flex justify-between">
                                    <span>{{ $submission->student?->name ?? 'N/A' }}</span>
                                    <span>{{ $submission->submitted_at?->format('Y-m-d H:i') }}</span>
                                </div>
                                <div class="text-sm text-gray-700">形式: {{ $submission->content_type }}</div>
                                @if($submission->content_url)
                                    <a class="text-indigo-600 underline" href="{{ Storage::disk('public')->url($submission->content_url) }}" target="_blank">ファイルを見る</a>
                                @endif
                                @if($submission->body)
                                    <p class="mt-1 text-gray-800">{{ $submission->body }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-600">まだ提出はありません。</p>
                        @endforelse
                    </div>
                </div>

                @can('update', $assignment)
                <div class="bg-white border rounded-xl p-4 shadow-sm">
                    <h3 class="text-lg font-semibold mb-3">リマインダー送信</h3>
                    <form method="POST" action="{{ route('assignments.remind', $assignment) }}" class="flex items-center gap-3">
                        @csrf
                        <select name="target" class="border rounded px-3 py-2">
                            <option value="unsubmitted">未提出の受講者</option>
                            <option value="all">全ての受講者</option>
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">送信</button>
                    </form>
                </div>
                @endcan
            </div>
        </div>
    </div>
</body>
</html>
