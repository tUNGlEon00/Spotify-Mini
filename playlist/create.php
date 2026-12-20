<?php
include "common.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    traKetQua(false, "Phương thức không hợp lệ!");
}

$name = trim($_POST["name"] ?? "");

if ($name == "") {
    traKetQua(false, "Tên playlist không được để trống!");
}

$nameSQL = mysqli_real_escape_string($conn, $name);

// Thêm playlist vào database
$sql = "INSERT INTO playlists (user_id, name)
        VALUES ($userId, '$nameSQL')";

if (mysqli_query($conn, $sql)) {

    $playlistId = mysqli_insert_id($conn);

    traKetQua(true, "Tạo playlist thành công!", [
        "id" => $playlistId,
        "name" => $name
    ]);
}
else {
    traKetQua(false, "Không thể tạo playlist!");
}
?>