<?php
session_start();
include "../connect.php";

$thongBao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Xử lý ký tự đặc biệt
    $usernameSQL = mysqli_real_escape_string($conn, $username);
    $passwordSQL = mysqli_real_escape_string($conn, $password);

    // Tìm tài khoản
    $sql = "SELECT * FROM users
            WHERE username = '$usernameSQL'
            AND matkhau = '$passwordSQL'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        // Tạo session
        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        header("Location: ../index.php");
        exit;
    }
    else {
        $thongBao = "Tên đăng nhập hoặc mật khẩu không chính xác!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Spotify Mini</title>

    <link rel="stylesheet" href="auth.css">
</head>
<body>

    <div class="auth-container">

        <div class="logo">♫ Spotify Mini</div>

        <h2>Đăng nhập</h2>

        <?php if ($thongBao != "") { ?>
            <p class="auth-message">
                <?php echo htmlspecialchars($thongBao); ?>
            </p>
        <?php } ?>

        <form method="POST" class="auth-form">

            <input
                type="text"
                name="username"
                placeholder="Tên đăng nhập"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Mật khẩu"
                required
            >

            <button type="submit">Đăng nhập</button>

        </form>

        <div class="auth-divider"></div>

        <div class="auth-footer">
            Chưa có tài khoản?
            <a href="register.php">Đăng ký</a>
        </div>

        <a href="../index.php" class="home-link">
            ← Quay về trang chủ
        </a>

    </div>

</body>
</html>