<?php
include "common.php";

$sql = "SELECT
            p.id,
            p.name,
            COUNT(ps.song_id) AS total_songs
        FROM playlists AS p
        LEFT JOIN playlist_songs AS ps
            ON p.id = ps.playlist_id
        WHERE p.user_id = $userId
        GROUP BY p.id, p.name
        ORDER BY p.created_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    traKetQua(false, "Không thể lấy danh sách playlist!");
}

$playlists = [];

while ($row = mysqli_fetch_assoc($result)) {
    $playlists[] = $row;
}

traKetQua(true, "Lấy danh sách thành công!", $playlists);
?>