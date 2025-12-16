<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>課題作成</title>
    <link rel="stylesheet" href="https://unpkg.com/tailwindcss@3.4.1/dist/tailwind.min.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-500 to-purple-600 p-6">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-4 flex justify-between items-center">
            <div>
                <div class="text-sm opacity-90">課題</div>
                <h1 class="text-2xl font-bold">課題作成</h1>
            </div>
            <div class="text-sm">@auth ようこそ、{{ auth()->user()->name }} さん @endauth</div>
        </div>

        @if (session('status'))
            <div class="px-6 py-3 bg-green-50 text-green-700">{{ session('status') }}</div>
        @endif

        <div class="p-6 space-y-4">
            <form action="{{ route('assignments.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold mb-1">タイトル</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="w-full border rounded-lg px-3 py-2" required maxlength="200">
                    @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">説明</label>
                    <textarea name="description" class="w-full border rounded-lg px-3 py-2" rows="3">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">締切</label>
                        <input type="datetime-local" name="due_at" class="w-full border rounded-lg px-3 py-2" value="{{ old('due_at') }}">
                        @error('due_at') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">提出形式</label>
                        <select name="submission_type" class="w-full border rounded-lg px-3 py-2">
                            <option value="video" @selected(old('submission_type')==='video')>動画</option>
                            <option value="file" @selected(old('submission_type')==='file')>ファイル</option>
                            <option value="text" @selected(old('submission_type')==='text')>テキスト</option>
                        </select>
                        @error('submission_type') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">作成</button>
            </form>
        </div>
    </div>
</body>
</html>
