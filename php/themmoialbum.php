<?php
include('connect.php'); 
    if(isset($_POST['tenAlbum'])
        && isset($_POST['ngayPhatHanh'])){
            $tenAlbum = $_POST['tenAlbum'];
            $ngayPhatHanh = $_POST['ngayPhatHanh'];
            if(!empty($tenAlbum)
                && !empty($ngayPhatHanh)){
                $sql = "INSERT INTO `album`(`ten_album`, `ngay_phat_hanh`) VALUES ('$tenAlbum', '$ngayPhatHanh')";
                
                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=album");
                    exit;
                }
                else{
                    echo "thêm không thành công!";
                }
            }else{
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm mới album</h1>
    <form action="index.php?trang=themmoialbum" method="POST">
        <div>
            <p>Tên album</p>
            <input name="tenAlbum" type="text">
        </div>

        <div>
            <p>Ngày phát hành</p>
            <input name="ngayPhatHanh" type="date">
        </div>
        <div>
            <button>Thêm</button>
        </div>
            
    </form>
</body>
</html>