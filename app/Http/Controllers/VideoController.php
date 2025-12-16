<?php

namespace App\Http\Controllers;

use App\Models\Annotation;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function create()
    {
        return view('videos.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Video::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/webm', 'max:2048000'], // 約2GB
        ]);

        $path = $data['file']->store('videos', 'public');

        $video = Video::create([
            'owner_user_id' => Auth::id(),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'duration_sec' => 0,
            'storage_url' => $path,
            'visibility' => 'private',
            'file_size' => $data['file']->getSize(),
        ]);

        return redirect()->route('videos.show', $video)->with('status', 'アップロードしました');
    }

    public function show(Video $video)
    {
        $this->authorize('view', $video);

        $annotations = $video->annotations()->with('author')->orderBy('timestamp_sec')->get();

        return view('videos.show', [
            'video' => $video,
            'annotations' => $annotations,
            'videoUrl' => Storage::url($video->storage_url),
        ]);
    }

    public function storeAnnotation(Request $request, Video $video)
    {
        $this->authorize('view', $video);

        $data = $request->validate([
            'body' => ['required', 'string'],
            'timestamp_sec' => ['required', 'integer', 'min:0'],
            'annotation_type' => ['nullable', 'string', 'max:20'],
            'parent_comment_id' => ['nullable', 'integer', 'exists:annotations,id'],
            'capture_image' => ['nullable', 'string'],
        ]);

        $snapshotPath = null;

        // キャプチャ画像がある場合、base64デコードして保存
        if (!empty($data['capture_image'])) {
            $imageData = $data['capture_image'];

            // data:image/png;base64, のプレフィックスを削除
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $type = strtolower($type[1]);

                $imageData = base64_decode($imageData);

                if ($imageData !== false) {
                    $fileName = 'snapshots/' . uniqid() . '.' . $type;
                    Storage::disk('public')->put($fileName, $imageData);
                    $snapshotPath = $fileName;
                }
            }
        }

        $annotation = new Annotation([
            'body' => $data['body'],
            'timestamp_sec' => $data['timestamp_sec'],
            'annotation_type' => $data['annotation_type'] ?? 'text',
            'parent_comment_id' => $data['parent_comment_id'] ?? null,
            'snapshot_path' => $snapshotPath,
        ]);

        $annotation->author()->associate(Auth::user());
        $annotation->video()->associate($video);
        $annotation->save();

        return redirect()->route('videos.show', $video)->with('status', 'コメントを追加しました');
    }
}
