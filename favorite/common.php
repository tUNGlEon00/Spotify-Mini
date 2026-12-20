
<?php
session_start();
include "../connect.php";

header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION["user_id"])) {
    echo json_encode([
        "success" => false,
        "message" => "Vui lòng đăng nhập!"
    ]);
    exit;
}

$userId = (int) $_SESSION["user_id"];

function traKetQua($success, $message, $data = null) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}
?>
