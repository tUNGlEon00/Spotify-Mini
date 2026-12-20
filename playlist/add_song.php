<?php
include "common.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    traKetQua(false, "Phương thức không hợp lệ!");
}

$playlistId = (int) ($_POST["playlist_id"] ?? 0);
$songId = (int) ($_POST["song_id"] ?? 0);

if ($playlistId <= 0 || $songId <= 0) {
    traKetQua(false, "Dữ liệu không hợp lệ!");
}

// Kiểm tra playlist có thuộc người dùng hiện tại không
$sqlCheck = "SELECT id FROM playlists
             WHERE id = $playlistId
             AND user_id = $userId";

$resultCheck = mysqli_query($conn, $sqlCheck);

if (mysqli_num_rows($resultCheck) == 0) {
    traKetQua(false, "Bạn không có quyền chỉnh sửa playlist này!");
}

// Kiểm tra bài hát có tồn tại không
$sqlSong = "SELECT id FROM songs WHERE id = $songId";
$resultSong = mysqli_query($conn, $sqlSong);

if (mysqli_num_rows($resultSong) == 0) {
    traKetQua(false, "Bài hát không tồn tại!");
}

// Thêm bài hát vào playlist
$sqlInsert = "INSERT INTO playlist_songs (playlist_id, song_id)
              VALUES ($playlistId, $songId)";

if (mysqli_query($conn, $sqlInsert)) {
    traKetQua(true, "Đã thêm bài hát vào playlist!");
}
else {
    // Có thể do bài hát đã tồn tại trong playlist
    if (mysqli_errno($conn) == 1062) {
        traKetQua(false, "Bài hát đã có trong playlist này!");
    }

    traKetQua(false, "Không thể thêm bài hát!");
}
?>