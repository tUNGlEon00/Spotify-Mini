<?php
include "common.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    traKetQua(false, "Phương thức không hợp lệ!");
}

$playlistId = (int) ($_POST["playlist_id"] ?? 0);

if ($playlistId <= 0) {
    traKetQua(false, "Playlist không hợp lệ!");
}

// Chỉ xóa playlist thuộc về người đang đăng nhập
$sql = "DELETE FROM playlists
        WHERE id = $playlistId
        AND user_id = $userId";

if (mysqli_query($conn, $sql)) {

    if (mysqli_affected_rows($conn) > 0) {
        traKetQua(true, "Đã xóa playlist!");
    }
    else {
        traKetQua(false, "Không tìm thấy playlist hoặc bạn không có quyền xóa!");
    }
}
else {
    traKetQua(false, "Xóa playlist thất bại!");
}
?>