
<?php
include "common.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    traKetQua(false, "Phương thức không hợp lệ!");
}

$songId = isset($_POST["song_id"]) ? (int) $_POST["song_id"] : 0;

if ($songId <= 0) {
    traKetQua(false, "ID bài hát không hợp lệ!");
}

// Kiểm tra bài hát có tồn tại không
$sqlCheck = "SELECT id FROM songs WHERE id = $songId";
$resultCheck = mysqli_query($conn, $sqlCheck);

if (!$resultCheck || mysqli_num_rows($resultCheck) === 0) {
    traKetQua(false, "Bài hát không tồn tại!");
}

// Thêm vào danh sách yêu thích
$sql = "INSERT INTO favorite_songs (user_id, song_id)
        VALUES ($userId, $songId)";

if (mysqli_query($conn, $sql)) {
    traKetQua(true, "Đã thêm vào bài hát yêu thích!");
}

// Nếu bài hát đã được yêu thích từ trước
if (mysqli_errno($conn) == 1062) {
    traKetQua(true, "Bài hát đã có trong danh sách yêu thích!");
}

traKetQua(false, "Không thể thêm bài hát!");
?>
