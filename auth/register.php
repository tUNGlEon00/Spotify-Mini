<?php
session_start();
include "../connect.php";

$thongBao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    // Kiểm tra dữ liệu
    if ($username == "" || $email == "" || $password == "") {
        $thongBao = "Vui lòng nhập đầy đủ thông tin!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $thongBao = "Email không hợp lệ!";
    }
    elseif ($password !== $confirmPassword) {
        $thongBao = "Mật khẩu xác nhận không khớp!";
    }
    else {

        // Xử lý ký tự đặc biệt trước khi ghép vào SQL
        $usernameSQL = mysqli_real_escape_string($conn, $username);
        $emailSQL = mysqli_real_escape_string($conn, $email);
        $passwordSQL = mysqli_real_escape_string($conn, $password);

        // Kiểm tra tài khoản đã tồn tại
        $sql = "SELECT id FROM users
                WHERE username = '$usernameSQL'
                OR email = '$emailSQL'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $thongBao = "Username hoặc email đã tồn tại!";
        }
        else {

            // Lưu mật khẩu nguyên văn
            $sqlInsert = "INSERT INTO users (username, email, matkhau)
                          VALUES ('$usernameSQL', '$emailSQL', '$passwordSQL')";

            if (mysqli_query($conn, $sqlInsert)) {
                header("Location: login.php");
                exit;
            }
            else {
                $thongBao = "Đăng ký thất bại!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Spotify Mini</title>

    <link rel="stylesheet" href="auth.css">
</head>
<body>

    <div class="auth-container">

        <div class="logo">♫ Spotify Mini</div>

        <h2>Tạo tài khoản</h2>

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
                type="email"
                name="email"
                placeholder="Email"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Mật khẩu"
                required
            >

            <input
                type="password"
                name="confirmPassword"
                placeholder="Nhập lại mật khẩu"
                required
            >

            <button type="submit">Đăng ký</button>

        </form>

        <div class="auth-divider"></div>

        <div class="auth-footer">
            Đã có tài khoản?
            <a href="login.php">Đăng nhập</a>
        </div>

        <a href="../index.php" class="home-link">
            ← Quay về trang chủ
        </a>

    </div>

</body>
</html>