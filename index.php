<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPOTIFY</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
        <?php
            session_start();
            include "connect.php";
        ?>
        <?php
            $sql = "select * from genres";

            $result = mysqli_query($conn, $sql);
            // if (!$result) {
            //     die("Lỗi truy vấn: " . mysqli_error($conn));
            // }
        ?>
        <div class="container">
        <header class="topbar">
            <h2 class="logo">♫ Spotify Mini</h2>
  
            <!-- KHU VỰC ĐIỀU HƯỚNG -->
             
            <div class="nagivation">
                <!-- Nút Home -->
                <a href="index.php" class="home-btn active">
                    <i class="bi bi-house-door-fill"></i>
                </a> 

               <!-- Thanh tìm kiếm  -->
                <div class="search-container">
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>

                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Bạn muốn phát nội dung gì?"
                        >

                        <button id="clearSearch" class="clear-btn">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Khu vực hiển thị kết quả tìm kiếm -->
                <div id="searchResults" class="search-results"></div>

            </div>
            <?php if (isset($_SESSION["user_id"])) { ?>

            <div class="account">
                <span>
                    Xin chào,
                    <?php echo htmlspecialchars($_SESSION["username"]); ?>
                </span>

                <a href="auth/logout.php">Đăng xuất</a>
            </div>

        <?php } else { ?>

            <div class="account">
                <a href="auth/login.php">Đăng nhập</a>
                <a href="auth/register.php">Đăng ký</a>
            </div>

        <?php } ?>
        </header>
        <main class="main-content">
            <aside class="side-bar">
                <div class="library">
                    <h4>Thư viện</h4>
                    <button class="create-btn">
                        <i class="bi bi-plus-lg"></i>
                        <span>Tạo</span>
                    </button>
                </div>
                <div class="list">
                    <!-- Bài hát đã thích  -->
                    <button class="library-item active" data-target="likedSongs">
                        <i class="bi bi-heart-fill"></i>
                        <span>Bài hát đã thích</span>
                    </button> 

                    <!-- Playlist  -->
                    <button class="library-item" data-target="playlists">
                        <i class="bi bi-music-note-list"></i>
                        <span>Playlist</span>
                    </button>

                    <!-- Khu vực danh sách có thể cuộn  -->
                    <div class="library-scroll">
                        <!-- Nội dung bài hát yêu thích  -->
                        <div class="library-content active" id="likedSongs">
                            <div id="favoriteSongList">
                                <p class="favorite-empty">
                                    Đang tải danh sách yêu thích...
                                </p>
                                
                            </div>
                        </div>    
                        <!-- Nội dung Playlist  -->
                        <div class="library-content" id="playlists">
                            <div class="library-song">
                                <div class="library-cover playlist-cover">
                                    <i class="bi bi-music-note-list"></i>
                                </div>
                            </div>
                            <div class="library-song">
                                <div class="library-cover playlist-cover">
                                    <i class="bi bi-music-note-list"></i>
                                </div>
                            </div>
                        </div>  
                    </div> 
                </div>                
            </aside>
            <section class="content">
                <div class="menu">
                    <a href="#" class="type">Âm nhạc</a>
                </div>
                <div class="main">
                    <div class="music-list">
                    <?php
                    while($row = mysqli_fetch_assoc($result)){
                    ?>
                        <div class="type">
                            <h2><?php echo $row['name'] ?></h2>
                            <div class="popular">
                                <?php
                                    $genreId = $row['id'];
                                    $sqlSong = "SELECT
                                                    s.id,
                                                    s.duration_seconds,
                                                    s.release_year,
                                                    s.description,
                                                    s.cover_path,
                                                    s.audio_path,
                                                    s.title AS song_name,
                                                    a.name AS artist_name,
                                                    g.name AS genre_name
                                                FROM songs AS s
                                                INNER JOIN artists AS a
                                                    ON s.artist_id = a.id
                                                INNER JOIN song_genres AS sg
                                                    ON s.id = sg.song_id
                                                INNER JOIN genres AS g
                                                    ON sg.genre_id = g.id
                                                where g.id = $genreId;";
                                    $resultSong = mysqli_query($conn, $sqlSong);                
                                    while($rowSong = mysqli_fetch_assoc($resultSong)) { 
                                ?>
                                <div class="music-card"
                                    data-song-id="<?php echo $rowSong['id']; ?>"
                                    data-title="<?php echo htmlspecialchars($rowSong['song_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-artist="<?php echo htmlspecialchars($rowSong['artist_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-audio="<?php echo htmlspecialchars($rowSong['audio_path'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-cover="<?php echo htmlspecialchars($rowSong['cover_path'], ENT_QUOTES, 'UTF-8'); ?>">

                                    <img src="<?php echo htmlspecialchars($rowSong['cover_path'], ENT_QUOTES, 'UTF-8'); ?>" class="cover">

                                    <h3><?php echo htmlspecialchars($rowSong['song_name'], ENT_QUOTES, 'UTF-8'); ?></h3>

                                    <p><?php echo htmlspecialchars($rowSong['artist_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                                </div>
                                    <?php } ?>
                            </div>
                        </div>    
                    <?php } ?>   
                    </div>
                
                    <footer class="linkRelevant">
                        <div class="link">Công ty</div>
                        <div class="link">Cộng đồng</div>
                        <div class="link">Đường liên kết hữu ích</div>
                        <div class="link">Các gói của Spotify</div>
                    </footer>

                </div>
                
                
            </section> 
        </main>
    </div>
    <footer class="player">
        <div class="song-info">
            <img src="" class="mini-cover" id="miniCover">
            <div>
                <h4 id="songTitle">No song selected</h4>
                <p id="artistName">Unknown Artist</p>
            </div>
        </div>
        <div class="controls">
            <div class="player-center">
                <!-- Các nút điều khiển -->
                <div class="player-controls">
                    <i class="bi bi-skip-start-fill"></i>
                    <i class="bi bi-play-fill" id="playBtn"></i>
                    <i class="bi bi-skip-end-fill"></i>
                </div>

                <!-- Thanh tiến trình -->
                <div class="progress-container">

                    <span id="currentTime">0:00</span>

                    <input 
                        type="range"
                        id="progressBar"
                        min="0"
                        max="100"
                        value="0"
                    >
                    
                    <span id="duration">0:00</span>

                </div> 
            </div>

            <div class="volAndfScreen">
                <div class="volume-container">
                    <i class="bi bi-volume-up-fill" id="volumeBtn"></i>

                    <input 
                        type="range"
                        id="volumeBar"
                        min="0"
                        max="100"
                        value="100"
                    >    
                </div>
                <i class="bi bi-fullscreen"></i>
            </div>
        </div>

        <!-- Audio -->
        <audio id="audioPlayer"></audio>
    </footer>
    

    <!-- Cửa sổ tạo Playlist  -->
    <div class="modal" id="playlistModal">
        <div class="modal-content">
            <h3>Tạo Playlist mới</h3>

            <input
                type="text"
                id="playlistName"
                placeholder="Nhập tên Playlist..."
            >
            
            <div class="modal-buttons">
                <button id="cancelPlaylist">Hủy</button>
                <button id="confirmPlaylist">Tạo</button>
            </div>
        </div>
    </div> 
    <script src="app.js"></script>
</body>
</html>