<?php
include "common.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    traKetQua(false, "Phương thức không hợp lệ!");
}

$playlistId = (int) ($_POST["playlist_id"] ?? 0);
$songId = (int) ($_POST["song_id"] ?? 0);

// Kiểm tra playlist thuộc người dùng
$sqlCheck = "SELECT id FROM playlists
             WHERE id = $playlistId
             AND user_id = $userId";

$resultCheck = mysqli_query($conn, $sqlCheck);

if (mysqli_num_rows($resultCheck) == 0) {
    traKetQua(false, "Bạn không có quyền chỉnh sửa playlist này!");
}

// Xóa bài hát khỏi playlist
$sql = "DELETE FROM playlist_songs
        WHERE playlist_id = $playlistId
        AND song_id = $songId";

if (mysqli_query($conn, $sql)) {

    if (mysqli_affected_rows($conn) > 0) {
        traKetQua(true, "Đã xóa bài hát khỏi playlist!");
    }
    else {
        traKetQua(false, "Bài hát không nằm trong playlist!");
    }
}
else {
    traKetQua(false, "Xóa bài hát thất bại!");
}
?>