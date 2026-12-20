<?php
include "common.php";

$playlistId = (int) ($_GET["playlist_id"] ?? 0);

// Kiểm tra quyền sở hữu playlist
$sqlCheck = "SELECT id FROM playlists
             WHERE id = $playlistId
             AND user_id = $userId";

$resultCheck = mysqli_query($conn, $sqlCheck);

if (mysqli_num_rows($resultCheck) == 0) {
    traKetQua(false, "Không tìm thấy playlist!");
}

// Lấy danh sách bài hát
$sql = "SELECT
            s.id,
            s.title,
            s.duration_seconds,
            s.audio_path,
            s.cover_path,
            a.name AS artist_name
        FROM playlist_songs AS ps
        INNER JOIN songs AS s
            ON ps.song_id = s.id
        INNER JOIN artists AS a
            ON s.artist_id = a.id
        WHERE ps.playlist_id = $playlistId
        ORDER BY ps.added_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    traKetQua(false, "Không thể lấy danh sách bài hát!");
}

$songs = [];

while ($row = mysqli_fetch_assoc($result)) {
    $songs[] = $row;
}

traKetQua(true, "Lấy bài hát thành công!", $songs);
?>