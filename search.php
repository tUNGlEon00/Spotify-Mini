
<?php
include "connect.php";

header("Content-Type: application/json; charset=UTF-8");

// Lấy từ khóa tìm kiếm
$keyword = isset($_GET["keyword"])
    ? trim($_GET["keyword"])
    : "";

if ($keyword === "") {
    echo json_encode([
        "success" => true,
        "data" => []
    ]);
    exit;
}

// Chống lỗi ký tự đặc biệt trong SQL
$keywordSQL = mysqli_real_escape_string($conn, $keyword);

// Tìm kiếm theo tên bài hát hoặc tên nghệ sĩ
$sql = "SELECT
            s.id,
            s.title,
            s.duration_seconds,
            s.audio_path,
            s.cover_path,
            a.name AS artist_name
        FROM songs s
        INNER JOIN artists a ON s.artist_id = a.id
        WHERE s.title LIKE '%$keywordSQL%'
           OR a.name LIKE '%$keywordSQL%'
        ORDER BY s.title ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode([
        "success" => false,
        "message" => "Lỗi truy vấn dữ liệu!"
    ]);
    exit;
}

$songs = [];

while ($row = mysqli_fetch_assoc($result)) {
    $songs[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $songs
]);
?>
