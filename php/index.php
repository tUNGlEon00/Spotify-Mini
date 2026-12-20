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
    <?php
        session_start();
        if(!isset($_SESSION['dangNhapThanhCong']) && !$_SESSION['dangNhapThanhCong'] == "sucses"){
            header('location: dangnhap.php');
        }
    ?>
    <nav>
        <ul>
            <li><a href="index.php?trang=taikhoan">Tài khoản</a></li>
            <li><a href="index.php?trang=baihat">Bài hát</a></li>
            <li><a href="index.php?trang=casi">Ca sĩ</a></li>
            <li><a href="index.php?trang=album">Album</a></li>
            <li><a href="index.php?trang=theloai">Thể loại</a></li>
            <li><a href="index.php?trang=yeuthich">Yêu thích</a></li>
            <li><a href="index.php?trang=playlist">Playlist</a></li>
            <li><a href="index.php?trang=dangxuat">Đăng xuất</a></li>
        </ul>
    </nav>
    <?php
        if(isset($_GET['trang'])){
            switch($_GET['trang']){
                case "taikhoan":
                    include("taikhoan.php");
                    break;
                case "themmoitaikhoan":
                    include("themmoitaikhoan.php");
                    break;
                case "capnhattaikhoan":
                    include("capnhattaikhoan.php");
                    break;
                case "xoataikhoan":
                    include("xoataikhoan.php");
                    break;
                case "baihat":
                    include("baihat.php");
                    break;
                case "themmoibaihat":
                    include("themmoibaihat.php");
                    break;
                case "capnhatbaihat":
                    include("capnhatbaihat.php");
                    break;
                case "xoabaihat":
                    include("xoabaihat.php");
                    break;
                case "casi":
                    include("casi.php");
                    break;
                case "themmoicasi":
                    include("themmoicasi.php");
                    break;
                case "capnhatcasi":
                    include("capnhatcasi.php");
                    break;
                case "xoacasi":
                    include("xoacasi.php");
                    break;
                case "album":
                    include("album.php");
                    break;
                case "themmoialbum":
                    include("themmoialbum.php");
                    break;
                case "capnhatalbum":
                    include("capnhatalbum.php");
                    break;
                case "xoaalbum":
                    include("xoaalbum.php");
                    break;
                case "theloai":
                    include("theloai.php");
                    break;
                case "themmoitheloai":
                    include("themmoitheloai.php");
                    break;
                case "capnhattheloai":
                    include("capnhattheloai.php");
                    break;
                case "xoatheloai":
                    include("xoatheloai.php");
                    break;
                case "yeuthich":
                    include("yeuthich.php");
                    break;
                case "playlist":
                    include("playlist.php");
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