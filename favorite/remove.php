
<?php
include "common.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    traKetQua(false, "Phương thức không hợp lệ!");
}

$songId = isset($_POST["song_id"]) ? (int) $_POST["song_id"] : 0;

if ($songId <= 0) {
    traKetQua(false, "ID bài hát không hợp lệ!");
}

$sql = "DELETE FROM favorite_songs
        WHERE user_id = $userId
        AND song_id = $songId";

if (mysqli_query($conn, $sql)) {
    traKetQua(true, "Đã bỏ yêu thích bài hát!");
}

traKetQua(false, "Không thể bỏ yêu thích!");
?>
