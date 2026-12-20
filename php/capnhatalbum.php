<?php
include('connect.php'); 
    $id = $_GET['id'];
    $sql = "select * from album where id = $id";   
    $ketQua = mysqli_query($conn, $sql);
    $album = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['tenAlbum'])
                && isset($_POST['ngayPhatHanh'])){
            $tenAlbum = $_POST['tenAlbum'];
            $ngayPhatHanh = $_POST['ngayPhatHanh'];
            if(!empty($tenAlbum)
            && !empty($ngayPhatHanh)){
                $sql = "UPDATE `album` 
                SET `ten_album`='$tenAlbum', `ngay_phat_hanh`='$ngayPhatHanh' 
                WHERE `id`='$id'";
                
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
    <h1>Cập nhật album</h1>
    <form action="index.php?trang=capnhatalbum&id=<?php echo $id ?>" method="POST">
        <div>
            <p>Tên album</p>
            <input name="tenAlbum" value="<?php echo $album['ten_album'] ?>" type="text">
        </div>

        <div>
            <p>Ngày phát hành</p>
            <input name="ngayPhatHanh" type="date">
        </div>
    
        <div>
            <button>Cập Nhật</button>
        </div>
    </form>
</body>
</html>