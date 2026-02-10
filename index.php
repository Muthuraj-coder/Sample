<?php
// Simple PHP Music Player
// Session handling
session_start();

// Initialize playlist data
$playlists = [
    [
        'id' => 1,
        'title' => 'Daily Mix 1',
        'description' => 'The Weeknd, Dua Lipa, and more',
        'icon' => '🎵',
        'songs' => [
            ['title' => 'Blinding Lights', 'artist' => 'The Weeknd', 'duration' => '3:20'],
            ['title' => 'Levitating', 'artist' => 'Dua Lipa', 'duration' => '3:23'],
            ['title' => 'Save Your Tears', 'artist' => 'The Weeknd', 'duration' => '3:35'],
        ]
    ],
    [
        'id' => 2,
        'title' => 'Rock Classics',
        'description' => 'Legendary rock anthems',
        'icon' => '🎸',
        'songs' => [
            ['title' => 'Bohemian Rhapsody', 'artist' => 'Queen', 'duration' => '5:55'],
            ['title' => 'Hotel California', 'artist' => 'Eagles', 'duration' => '6:30'],
            ['title' => 'Sweet Child O Mine', 'artist' => 'Guns N Roses', 'duration' => '5:56'],
        ]
    ],
    [
        'id' => 3,
        'title' => 'Chill Lofi',
        'description' => 'Beats to relax and study',
        'icon' => '🎧',
        'songs' => [
            ['title' => 'Sunset Drive', 'artist' => 'Lofi Beats', 'duration' => '2:45'],
            ['title' => 'Coffee Shop', 'artist' => 'Chill Hop', 'duration' => '3:12'],
            ['title' => 'Rainy Days', 'artist' => 'Study Beats', 'duration' => '2:58'],
        ]
    ],
    [
        'id' => 4,
        'title' => 'Hot Hits',
        'description' => 'Today\'s biggest hits',
        'icon' => '🔥',
        'songs' => [
            ['title' => 'Anti-Hero', 'artist' => 'Taylor Swift', 'duration' => '3:20'],
            ['title' => 'As It Was', 'artist' => 'Harry Styles', 'duration' => '2:47'],
            ['title' => 'Flowers', 'artist' => 'Miley Cyrus', 'duration' => '3:20'],
        ]
    ],
    [
        'id' => 5,
        'title' => 'Nighttime Jazz',
        'description' => 'Smooth jazz for late nights',
        'icon' => '🌙',
        'songs' => [
            ['title' => 'Take Five', 'artist' => 'Dave Brubeck', 'duration' => '5:24'],
            ['title' => 'So What', 'artist' => 'Miles Davis', 'duration' => '9:22'],
            ['title' => 'Autumn Leaves', 'artist' => 'Bill Evans', 'duration' => '5:05'],
        ]
    ],
];

// Handle AJAX requests
if (isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    switch ($_POST['action']) {
        case 'get_playlist':
            $playlistId = intval($_POST['playlist_id']);
            foreach ($playlists as $playlist) {
                if ($playlist['id'] == $playlistId) {
                    echo json_encode($playlist);
                    exit;
                }
            }
            break;
            
        case 'save_favorite':
            if (!isset($_SESSION['favorites'])) {
                $_SESSION['favorites'] = [];
            }
            $songTitle = $_POST['song_title'];
            $_SESSION['favorites'][] = $songTitle;
            echo json_encode(['success' => true, 'message' => 'Added to favorites']);
            exit;
            
        case 'get_favorites':
            echo json_encode($_SESSION['favorites'] ?? []);
            exit;
    }
}

// Get user greeting based on time
$hour = date('G');
if ($hour < 12) {
    $greeting = 'Good morning';
} elseif ($hour < 18) {
    $greeting = 'Good afternoon';
} else {
    $greeting = 'Good evening';
}

// Track page views
if (!isset($_SESSION['page_views'])) {
    $_SESSION['page_views'] = 0;
}
$_SESSION['page_views']++;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vibeify - Your Music Universe (PHP)</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', sans-serif;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            color: #fff;
            overflow-x: hidden;
        }

        .container {
            display: grid;
            grid-template-columns: 250px 1fr;
            grid-template-rows: 1fr auto;
            height: 100vh;
            gap: 0;
        }

        /* Sidebar */
        .sidebar {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            padding: 24px;
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo::before {
            content: "♫";
            font-size: 32px;
            -webkit-text-fill-color: #667eea;
        }

        .nav-item {
            padding: 12px 16px;
            margin-bottom: 8px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 24px 0;
        }

        .stats-box {
            background: rgba(102, 126, 234, 0.2);
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 12px;
        }

        .stats-box p {
            margin: 4px 0;
            color: rgba(255, 255, 255, 0.8);
        }

        /* Main Content */
        .main-content {
            overflow-y: auto;
            padding: 32px;
        }

        .header {
            margin-bottom: 32px;
        }

        .header h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #fff 0%, #a0a0a0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 16px;
        }

        .server-time {
            display: inline-block;
            background: rgba(102, 126, 234, 0.3);
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            margin-top: 8px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 24px;
            margin-bottom: 48px;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.2) 0%, rgba(118, 75, 162, 0.2) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .card:hover::before {
            opacity: 1;
        }

        .card-content {
            position: relative;
            z-index: 1;
        }

        .card-image {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 8px;
            margin-bottom: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            position: relative;
            overflow: hidden;
        }

        .play-button {
            position: absolute;
            bottom: 16px;
            right: 16px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #1db954;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
            box-shadow: 0 8px 16px rgba(29, 185, 84, 0.3);
            z-index: 2;
        }

        .card:hover .play-button {
            opacity: 1;
            transform: translateY(0);
        }

        .play-button:hover {
            background: #1ed760;
            transform: scale(1.1);
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .card-subtitle {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
        }

        .song-count {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 4px;
        }

        /* Player */
        .player {
            grid-column: 1 / -1;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 16px 24px;
            display: grid;
            grid-template-columns: 1fr 2fr 1fr;
            align-items: center;
            gap: 24px;
        }

        .now-playing {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .now-playing-image {
            width: 56px;
            height: 56px;
            border-radius: 8px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .now-playing-info h4 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .now-playing-info p {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
        }

        .player-controls {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .controls-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
        }

        .control-btn {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            font-size: 20px;
            padding: 8px;
            transition: all 0.3s ease;
            border-radius: 50%;
        }

        .control-btn:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }

        .control-btn.play-pause {
            background: #fff;
            color: #000;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .control-btn.play-pause:hover {
            transform: scale(1.1);
        }

        .progress-bar {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .time {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.6);
            min-width: 40px;
        }

        .progress {
            flex: 1;
            height: 4px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .progress-filled {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
            width: 30%;
            position: relative;
        }

        .volume-control {
            display: flex;
            align-items: center;
            gap: 12px;
            justify-content: flex-end;
        }

        .volume-icon {
            font-size: 20px;
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
        }

        .volume-bar {
            width: 100px;
            height: 4px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
            cursor: pointer;
            position: relative;
        }

        .volume-filled {
            height: 100%;
            background: #fff;
            border-radius: 2px;
            width: 70%;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: rgba(30, 30, 30, 0.95);
            border-radius: 16px;
            padding: 32px;
            max-width: 500px;
            width: 90%;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .modal-header {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .song-list {
            list-style: none;
        }

        .song-item {
            padding: 12px;
            margin-bottom: 8px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .song-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .song-info {
            flex: 1;
        }

        .song-title {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .song-artist {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
        }

        .close-modal {
            background: #667eea;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
            font-size: 14px;
            font-weight: 600;
        }

        .close-modal:hover {
            background: #764ba2;
        }

        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                display: none;
            }
            
            .player {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .volume-control {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">Vibeify</div>
            
            <nav>
                <div class="nav-item active">
                    <span>🏠</span> Home
                </div>
                <div class="nav-item">
                    <span>🔍</span> Search
                </div>
                <div class="nav-item">
                    <span>📚</span> Your Library
                </div>
            </nav>
            
            <div class="divider"></div>
            
            <div class="nav-item">
                <span>➕</span> Create Playlist
            </div>
            <div class="nav-item">
                <span>❤️</span> Liked Songs
            </div>
            
            <div class="stats-box">
                <p><strong>Session Info</strong></p>
                <p>Page Views: <?php echo $_SESSION['page_views']; ?></p>
                <p>Session ID: <?php echo substr(session_id(), 0, 8); ?>...</p>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <h1><?php echo $greeting; ?></h1>
                <p>Your favorite music, powered by PHP</p>
                <span class="server-time">
                    🕐 Server Time: <?php echo date('F j, Y - g:i A'); ?>
                </span>
            </header>

            <section>
                <h2 class="section-title">Made For You</h2>
                <div class="cards-grid">
                    <?php foreach ($playlists as $playlist): ?>
                    <div class="card" data-playlist-id="<?php echo $playlist['id']; ?>">
                        <div class="card-content">
                            <div class="card-image"><?php echo $playlist['icon']; ?></div>
                            <div class="card-title"><?php echo htmlspecialchars($playlist['title']); ?></div>
                            <div class="card-subtitle"><?php echo htmlspecialchars($playlist['description']); ?></div>
                            <div class="song-count"><?php echo count($playlist['songs']); ?> songs</div>
                        </div>
                        <button class="play-button" onclick="openPlaylist(<?php echo $playlist['id']; ?>)">▶</button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>

        <!-- Player -->
        <div class="player">
            <div class="now-playing">
                <div class="now-playing-image">🎵</div>
                <div class="now-playing-info">
                    <h4 id="current-song">Select a song</h4>
                    <p id="current-artist">No artist</p>
                </div>
            </div>

            <div class="player-controls">
                <div class="controls-buttons">
                    <button class="control-btn">🔀</button>
                    <button class="control-btn">⏮</button>
                    <button class="control-btn play-pause" id="playPauseBtn">▶</button>
                    <button class="control-btn">⏭</button>
                    <button class="control-btn">🔁</button>
                </div>
                <div class="progress-bar">
                    <span class="time" id="current-time">0:00</span>
                    <div class="progress" id="progress">
                        <div class="progress-filled" id="progressFilled"></div>
                    </div>
                    <span class="time" id="total-time">0:00</span>
                </div>
            </div>

            <div class="volume-control">
                <span class="volume-icon">🔊</span>
                <div class="volume-bar" id="volumeBar">
                    <div class="volume-filled" id="volumeFilled"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for playlist songs -->
    <div class="modal" id="playlistModal">
        <div class="modal-content">
            <h2 class="modal-header" id="playlistTitle">Playlist</h2>
            <ul class="song-list" id="songList"></ul>
            <button class="close-modal" onclick="closeModal()">Close</button>
        </div>
    </div>

    <script>
        // Playlist data from PHP
        const playlists = <?php echo json_encode($playlists); ?>;
        
        let isPlaying = false;
        let currentSong = null;

        // Play/Pause functionality
        const playPauseBtn = document.getElementById('playPauseBtn');
        playPauseBtn.addEventListener('click', () => {
            isPlaying = !isPlaying;
            playPauseBtn.textContent = isPlaying ? '⏸' : '▶';
        });

        // Open playlist modal
        function openPlaylist(playlistId) {
            const playlist = playlists.find(p => p.id === playlistId);
            if (!playlist) return;

            document.getElementById('playlistTitle').textContent = playlist.title;
            const songList = document.getElementById('songList');
            songList.innerHTML = '';

            playlist.songs.forEach(song => {
                const li = document.createElement('li');
                li.className = 'song-item';
                li.innerHTML = `
                    <div class="song-info">
                        <div class="song-title">${song.title}</div>
                        <div class="song-artist">${song.artist}</div>
                    </div>
                    <div class="song-duration">${song.duration}</div>
                `;
                li.onclick = () => playSong(song);
                songList.appendChild(li);
            });

            document.getElementById('playlistModal').classList.add('show');
        }

        // Close modal
        function closeModal() {
            document.getElementById('playlistModal').classList.remove('show');
        }

        // Play a song
        function playSong(song) {
            document.getElementById('current-song').textContent = song.title;
            document.getElementById('current-artist').textContent = song.artist;
            document.getElementById('total-time').textContent = song.duration;
            
            isPlaying = true;
            playPauseBtn.textContent = '⏸';
            
            closeModal();
        }

        // Progress bar
        document.getElementById('progress').addEventListener('click', (e) => {
            const width = e.currentTarget.offsetWidth;
            const clickX = e.offsetX;
            const percentage = (clickX / width) * 100;
            document.getElementById('progressFilled').style.width = percentage + '%';
        });

        // Volume control
        document.getElementById('volumeBar').addEventListener('click', (e) => {
            const width = e.currentTarget.offsetWidth;
            const clickX = e.offsetX;
            const percentage = (clickX / width) * 100;
            document.getElementById('volumeFilled').style.width = percentage + '%';
        });

        // Navigation items
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', () => {
                document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
                item.classList.add('active');
            });
        });

        // Close modal on outside click
        document.getElementById('playlistModal').addEventListener('click', (e) => {
            if (e.target.id === 'playlistModal') {
                closeModal();
            }
        });
    </script>
</body>
</html>
