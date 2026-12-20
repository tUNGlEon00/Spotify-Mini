<?php
    session_start();

    // Kiểm tra đăng nhập
    if(!isset($_SESSION['dangNhapThanhCong']) || !$_SESSION['dangNhapThanhCong'] == "success"){
        header('location: dangnhap.php');
        exit;
    }

    // Xử lý đăng xuất trước khi xuất HTML
    if (isset($_GET['trang']) && $_GET['trang'] === 'dangxuat') {
        session_unset();
        session_destroy();

        header('Location: dangnhap.php');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <style>
        body{
            margin: 0px;
        }
        ul{
            margin: 0px;
        }
        nav{
            background-color: pink;
        }
        ul{
            display: flex;
            gap: 20px;
        }
        li{
            list-style: none;
            padding: 10px;
            a{
                text-decoration: none;
                color: black;
                font-weight: bold;
            }
            a:hover{
                background-color: grey;
            }
        }
    </style>
</head>
<body>
    
    <nav>
        <ul>
            <li><a href="index.php?trang=taikhoan">Tài khoản</a></li>
            <li><a href="index.php?trang=baihat">Bài hát</a></li>
            <li><a href="index.php?trang=theloai">Thể loại</a></li>
            <li><a href="index.php?trang=dangxuat">Đăng xuất</a></li>
        </ul>
    </nav>
    <?php
        if(isset($_GET['trang'])){
            switch($_GET['trang']){
                case "taikhoan":
                    include("users/taikhoan.php");
                    break;
                case "baihat":
                    include("songs/baihat.php");
                    break;
                case "theloai":
                    include("genres/theloai.php");
                    break;
                case "themmoitaikhoan":
                    include("users/themmoitaikhoan.php");
                    break;    
                case "xoataikhoan":
                    include("users/xoataikhoan.php");
                    break;    
                case "capnhattaikhoan":
                    include("users/capnhattaikhoan.php");
                    break;
                case "themmoitheloai":
                    include("genres/themmoitheloai.php");
                    break;
                case "xoatheloai":
                    include("genres/xoatheloai.php");
                    break;
                case "capnhattheloai":
                    include("genres/capnhattheloai.php");
                    break;
                case "themmoibaihat":
                    include("songs/themmoibaihat.php");
                    break;
                case "xoabaihat":
                    include("songs/xoabaihat.php");
                    break;
                case "capnhatbaihat":
                    include("songs/capnhatbaihat.php");
                    break;        
                case "dangxuat":
                    session_destroy();
                    header('location: dangnhap.php');
                    break;
            } 
        }
    ?>
</body>
</html>