
<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "spotify_mini";

    $conn = mysqli_connect(
        $servername,
        $username,
        $password,
        $database
    );

    if (!$conn) {
        die("Kết nối database thất bại: " . mysqli_connect_error());
    }

    mysqli_set_charset($conn, "utf8mb4");
?>
