<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $video->title }} - コーチングノート</title>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Google Sans', 'Roboto', sans-serif;
            background: #fff;
            color: #202124;
        }

        /* ヘッダー */
        .header {
            height: 64px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e0e0e0;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #5f6368;
            font-size: 20px;
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #4285f4, #34a853, #fbbc04, #ea4335);
            border-radius: 8px;
        }

        .video-title {
            font-size: 18px;
            font-weight: 400;
            color: #202124;
            max-width: 400px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .icon-btn {
            width: 40px;
            height: 40px;
            border: none;
            background: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5f6368;
            transition: background 0.2s;
        }

        .icon-btn:hover {
            background: #f1f3f4;
        }

        /* メインレイアウト */
        .main {
            display: flex;
            height: calc(100vh - 64px);
        }

        /* ビデオセクション */
        .video-section {
            flex: 1;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            overflow-y: auto;
        }

        .video-wrapper {
            position: relative;
            background: #000;
            border-radius: 8px;
            overflow: hidden;
        }

        .canvas-container {
            position: relative;
        }

        #videoPlayer {
            width: 100%;
            display: block;
        }

        #drawingCanvas {
            position: absolute;
            top: 0;
            left: 0;
            pointer-events: none;
        }

        #drawingCanvas.drawing {
            pointer-events: auto;
            cursor: crosshair;
        }

        /* コントロールバー */
        .controls {
            background: #202124;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .controls button {
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .controls button:hover {
            background: rgba(255,255,255,0.1);
        }

        .progress-container {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .progress-bar {
            flex: 1;
            height: 4px;
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
            cursor: pointer;
            position: relative;
        }

        .progress-bar:hover {
            height: 6px;
        }

        .progress-fill {
            height: 100%;
            background: #8ab4f8;
            border-radius: 2px;
            width: 0;
        }

        .time {
            color: #fff;
            font-size: 12px;
            font-family: 'Roboto Mono', monospace;
            min-width: 90px;
        }

        /* ツールバー */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .toolbar-group {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .toolbar-divider {
            width: 1px;
            height: 24px;
            background: #dadce0;
            margin: 0 8px;
        }

        .tool-btn {
            width: 36px;
            height: 36px;
            border: none;
            background: none;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5f6368;
            transition: all 0.15s;
        }

        .tool-btn:hover {
            background: #e8eaed;
        }

        .tool-btn.active {
            background: #e8f0fe;
            color: #1a73e8;
        }

        .color-btn {
            width: 24px;
            height: 24px;
            border: 2px solid transparent;
            border-radius: 50%;
            cursor: pointer;
            transition: transform 0.15s;
        }

        .color-btn:hover {
            transform: scale(1.1);
        }

        .color-btn.active {
            border-color: #1a73e8;
        }

        /* サイドパネル */
        .side-panel {
            width: 360px;
            border-left: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
            background: #fff;
        }

        .panel-header {
            padding: 16px 24px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 16px;
            font-weight: 500;
        }

        .panel-content {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
        }

        /* メモフォーム */
        .memo-form {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
        }

        .memo-input {
            width: 100%;
            min-height: 80px;
            border: none;
            resize: none;
            font-size: 14px;
            font-family: inherit;
            outline: none;
        }

        .memo-input::placeholder {
            color: #80868b;
        }

        .memo-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #e0e0e0;
        }

        .timestamp-badge {
            background: #f1f3f4;
            padding: 4px 12px;
            border-radius: 16px;
            font-size: 12px;
            color: #5f6368;
        }

        .btn-primary {
            background: #1a73e8;
            color: #fff;
            border: none;
            padding: 8px 24px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-primary:hover {
            background: #1557b0;
        }

        /* メモリスト */
        .memo-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .memo-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 16px;
            cursor: pointer;
            transition: box-shadow 0.2s;
        }

        .memo-card:hover {
            box-shadow: 0 1px 6px rgba(32,33,36,0.28);
        }

        .memo-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .memo-time {
            background: #1a73e8;
            color: #fff;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 500;
        }

        .memo-author {
            font-size: 12px;
            color: #5f6368;
        }

        .memo-body {
            font-size: 14px;
            line-height: 1.5;
            color: #202124;
        }

        .memo-thumbnail {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
            margin-top: 12px;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #5f6368;
        }

        .empty-state .material-icons-outlined {
            font-size: 48px;
            opacity: 0.5;
            margin-bottom: 16px;
        }

        /* レスポンシブ */
        @media (max-width: 960px) {
            .main {
                flex-direction: column;
            }

            .side-panel {
                width: 100%;
                max-height: 50vh;
                border-left: none;
                border-top: 1px solid #e0e0e0;
            }
        }
    </style>
</head>
<body>
    <!-- ヘッダー -->
    <header class="header">
        <div class="header-left">
            <a href="{{ route('dashboard') }}" class="logo">
                <div class="logo-icon"></div>
                <span>コーチングノート</span>
            </a>
            <span class="video-title">{{ $video->title }}</span>
        </div>
        <div class="header-right">
            @auth
                <span style="font-size: 14px; color: #5f6368; margin-right: 8px;">{{ auth()->user()->name }}</span>
            @endauth
            <button class="icon-btn" title="設定">
                <span class="material-icons-outlined">settings</span>
            </button>
        </div>
    </header>

    <main class="main">
        <!-- ビデオセクション -->
        <section class="video-section">
            <div class="video-wrapper">
                <div class="canvas-container">
                    <video id="videoPlayer" src="{{ $videoUrl }}"></video>
                    <canvas id="drawingCanvas"></canvas>
                </div>
                <div class="controls">
                    <button id="playBtn" title="再生">
                        <span class="material-icons-outlined">play_arrow</span>
                    </button>
                    <div class="progress-container">
                        <span class="time" id="currentTime">0:00</span>
                        <div class="progress-bar" id="progressBar">
                            <div class="progress-fill" id="progressFill"></div>
                        </div>
                        <span class="time" id="duration">0:00</span>
                    </div>
                    <button id="volumeBtn" title="音量">
                        <span class="material-icons-outlined">volume_up</span>
                    </button>
                    <button id="captureBtn" title="キャプチャ">
                        <span class="material-icons-outlined">photo_camera</span>
                    </button>
                    <button id="fullscreenBtn" title="全画面">
                        <span class="material-icons-outlined">fullscreen</span>
                    </button>
                </div>
            </div>

            <!-- ツールバー -->
            <div class="toolbar">
                <div class="toolbar-group">
                    <button class="tool-btn active" data-tool="select" title="選択">
                        <span class="material-icons-outlined">near_me</span>
                    </button>
                    <button class="tool-btn" data-tool="pen" title="ペン">
                        <span class="material-icons-outlined">edit</span>
                    </button>
                    <button class="tool-btn" data-tool="line" title="直線">
                        <span class="material-icons-outlined">horizontal_rule</span>
                    </button>
                    <button class="tool-btn" data-tool="circle" title="円">
                        <span class="material-icons-outlined">circle</span>
                    </button>
                    <button class="tool-btn" data-tool="arrow" title="矢印">
                        <span class="material-icons-outlined">arrow_forward</span>
                    </button>
                </div>

                <div class="toolbar-divider"></div>

                <div class="toolbar-group">
                    <button class="tool-btn" id="undoBtn" title="元に戻す">
                        <span class="material-icons-outlined">undo</span>
                    </button>
                    <button class="tool-btn" id="clearBtn" title="クリア">
                        <span class="material-icons-outlined">delete_outline</span>
                    </button>
                </div>

                <div class="toolbar-divider"></div>

                <div class="toolbar-group">
                    <div class="color-btn active" data-color="#ea4335" style="background:#ea4335" title="赤"></div>
                    <div class="color-btn" data-color="#1a73e8" style="background:#1a73e8" title="青"></div>
                    <div class="color-btn" data-color="#34a853" style="background:#34a853" title="緑"></div>
                    <div class="color-btn" data-color="#fbbc04" style="background:#fbbc04" title="黄"></div>
                    <div class="color-btn" data-color="#202124" style="background:#202124" title="黒"></div>
                </div>
            </div>
        </section>

        <!-- サイドパネル -->
        <aside class="side-panel">
            <div class="panel-header">メモ</div>
            <div class="panel-content">
                <form class="memo-form" id="memoForm" action="{{ route('videos.annotations.store', $video) }}" method="POST">
                    @csrf
                    <textarea class="memo-input" id="memoText" name="body" placeholder="メモを入力..." required></textarea>
                    <input type="hidden" id="timestampInput" name="timestamp_sec" value="0">
                    <input type="hidden" id="captureImageInput" name="capture_image" value="">
                    <div class="memo-actions">
                        <span class="timestamp-badge" id="timestampBadge">0:00</span>
                        <button type="submit" class="btn-primary">保存</button>
                    </div>
                </form>

                <div class="memo-list" id="memoList">
                    @forelse ($annotations as $annotation)
                        <div class="memo-card" onclick="jumpTo({{ $annotation->timestamp_sec }})">
                            <div class="memo-meta">
                                <span class="memo-time">{{ gmdate('i:s', $annotation->timestamp_sec) }}</span>
                                <span class="memo-author">{{ $annotation->author->name }}</span>
                            </div>
                            <div class="memo-body">{{ $annotation->body }}</div>
                            @if($annotation->snapshot_path)
                                <img src="{{ Storage::url($annotation->snapshot_path) }}" class="memo-thumbnail" alt="">
                            @endif
                        </div>
                    @empty
                        <div class="empty-state">
                            <span class="material-icons-outlined">note_add</span>
                            <p>メモがありません</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </aside>
    </main>

    <script>
        const video = document.getElementById('videoPlayer');
        const canvas = document.getElementById('drawingCanvas');
        const ctx = canvas.getContext('2d');

        let currentTool = 'select';
        let currentColor = '#ea4335';
        let isDrawing = false;
        let lastX = 0, lastY = 0;
        let startX = 0, startY = 0;
        let history = [];
        let snapshot = null;

        // 初期化
        video.addEventListener('loadedmetadata', () => {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            resizeCanvas();
        });

        function resizeCanvas() {
            const rect = video.getBoundingClientRect();
            canvas.style.width = rect.width + 'px';
            canvas.style.height = rect.height + 'px';
        }

        window.addEventListener('resize', resizeCanvas);

        // ビデオコントロール
        document.getElementById('playBtn').addEventListener('click', () => {
            if (video.paused) {
                video.play();
                document.querySelector('#playBtn .material-icons-outlined').textContent = 'pause';
            } else {
                video.pause();
                document.querySelector('#playBtn .material-icons-outlined').textContent = 'play_arrow';
            }
        });

        video.addEventListener('timeupdate', () => {
            const pct = (video.currentTime / video.duration) * 100;
            document.getElementById('progressFill').style.width = pct + '%';
            document.getElementById('currentTime').textContent = formatTime(video.currentTime);
            document.getElementById('duration').textContent = formatTime(video.duration);
            document.getElementById('timestampInput').value = Math.floor(video.currentTime);
            document.getElementById('timestampBadge').textContent = formatTime(video.currentTime);
        });

        document.getElementById('progressBar').addEventListener('click', (e) => {
            const rect = e.currentTarget.getBoundingClientRect();
            video.currentTime = ((e.clientX - rect.left) / rect.width) * video.duration;
        });

        document.getElementById('fullscreenBtn').addEventListener('click', () => {
            document.querySelector('.video-wrapper').requestFullscreen?.();
        });

        function formatTime(s) {
            if (isNaN(s)) return '0:00';
            return Math.floor(s/60) + ':' + String(Math.floor(s%60)).padStart(2,'0');
        }

        function jumpTo(sec) {
            video.currentTime = sec;
            video.play();
            document.querySelector('#playBtn .material-icons-outlined').textContent = 'pause';
        }

        // ツール選択
        document.querySelectorAll('.tool-btn[data-tool]').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tool-btn[data-tool]').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentTool = btn.dataset.tool;
                canvas.classList.toggle('drawing', currentTool !== 'select');
            });
        });

        // カラー選択
        document.querySelectorAll('.color-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentColor = btn.dataset.color;
            });
        });

        // Undo/Clear
        document.getElementById('undoBtn').addEventListener('click', () => {
            if (history.length > 0) {
                history.pop();
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                if (history.length > 0) ctx.putImageData(history[history.length-1], 0, 0);
            }
        });

        document.getElementById('clearBtn').addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            history = [];
        });

        // 描画
        canvas.addEventListener('mousedown', e => {
            if (currentTool === 'select') return;
            isDrawing = true;
            const rect = canvas.getBoundingClientRect();
            const sx = canvas.width / rect.width;
            const sy = canvas.height / rect.height;
            startX = lastX = (e.clientX - rect.left) * sx;
            startY = lastY = (e.clientY - rect.top) * sy;
            if (['line','circle','arrow'].includes(currentTool)) {
                snapshot = ctx.getImageData(0, 0, canvas.width, canvas.height);
            }
        });

        canvas.addEventListener('mousemove', e => {
            if (!isDrawing || currentTool === 'select') return;
            const rect = canvas.getBoundingClientRect();
            const sx = canvas.width / rect.width;
            const sy = canvas.height / rect.height;
            const x = (e.clientX - rect.left) * sx;
            const y = (e.clientY - rect.top) * sy;

            ctx.strokeStyle = currentColor;
            ctx.lineWidth = 3;
            ctx.lineCap = 'round';

            if (currentTool === 'pen') {
                ctx.beginPath();
                ctx.moveTo(lastX, lastY);
                ctx.lineTo(x, y);
                ctx.stroke();
                lastX = x; lastY = y;
            } else if (currentTool === 'line') {
                ctx.putImageData(snapshot, 0, 0);
                ctx.beginPath();
                ctx.moveTo(startX, startY);
                ctx.lineTo(x, y);
                ctx.stroke();
            } else if (currentTool === 'circle') {
                ctx.putImageData(snapshot, 0, 0);
                const r = Math.hypot(x - startX, y - startY);
                ctx.beginPath();
                ctx.arc(startX, startY, r, 0, Math.PI * 2);
                ctx.stroke();
            } else if (currentTool === 'arrow') {
                ctx.putImageData(snapshot, 0, 0);
                const angle = Math.atan2(y - startY, x - startX);
                ctx.beginPath();
                ctx.moveTo(startX, startY);
                ctx.lineTo(x, y);
                ctx.stroke();
                ctx.beginPath();
                ctx.moveTo(x, y);
                ctx.lineTo(x - 15*Math.cos(angle - Math.PI/6), y - 15*Math.sin(angle - Math.PI/6));
                ctx.moveTo(x, y);
                ctx.lineTo(x - 15*Math.cos(angle + Math.PI/6), y - 15*Math.sin(angle + Math.PI/6));
                ctx.stroke();
            }
        });

        canvas.addEventListener('mouseup', () => {
            if (isDrawing && currentTool !== 'select') {
                history.push(ctx.getImageData(0, 0, canvas.width, canvas.height));
                if (history.length > 20) history.shift();
            }
            isDrawing = false;
            snapshot = null;
        });

        canvas.addEventListener('mouseout', () => {
            isDrawing = false;
            snapshot = null;
        });

        // キャプチャ
        document.getElementById('captureBtn').addEventListener('click', () => {
            const tmp = document.createElement('canvas');
            tmp.width = video.videoWidth;
            tmp.height = video.videoHeight;
            const tmpCtx = tmp.getContext('2d');
            tmpCtx.drawImage(video, 0, 0);
            tmpCtx.drawImage(canvas, 0, 0);
            document.getElementById('captureImageInput').value = tmp.toDataURL('image/png');

            const btn = document.getElementById('captureBtn');
            btn.querySelector('.material-icons-outlined').textContent = 'check';
            setTimeout(() => btn.querySelector('.material-icons-outlined').textContent = 'photo_camera', 1500);
        });

        // フォーム送信
        document.getElementById('memoForm').addEventListener('submit', function() {
            if (!document.getElementById('captureImageInput').value) {
                const tmp = document.createElement('canvas');
                tmp.width = video.videoWidth;
                tmp.height = video.videoHeight;
                const tmpCtx = tmp.getContext('2d');
                tmpCtx.drawImage(video, 0, 0);
                tmpCtx.drawImage(canvas, 0, 0);
                document.getElementById('captureImageInput').value = tmp.toDataURL('image/png');
            }
        });
    </script>
</body>
</html>
