
<?php
include "common.php";

$sql = "SELECT
            s.id,
            s.title,
            s.duration_seconds,
            s.audio_path,
            s.cover_path,
            a.name AS artist_name
        FROM favorite_songs fs
        INNER JOIN songs s ON fs.song_id = s.id
        INNER JOIN artists a ON s.artist_id = a.id
        WHERE fs.user_id = $userId
        ORDER BY fs.created_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    traKetQua(false, "Không thể lấy danh sách yêu thích!");
}

$favorites = [];

while ($row = mysqli_fetch_assoc($result)) {
    $favorites[] = $row;
}

traKetQua(true, "Lấy danh sách thành công!", $favorites);
?>
