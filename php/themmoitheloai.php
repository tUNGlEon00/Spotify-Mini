<?php
include('connect.php'); 
    if(isset($_POST['tenTheLoai'])){
            $tenTheLoai = $_POST['tenTheLoai'];
            if(!empty($tenTheLoai)){
                $sql = "INSERT INTO `the_loai`(`ten_the_loai`) VALUES ('$tenTheLoai')";
                
                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=theloai");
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
    <h1>Thêm mới thể loại</h1>
    <form action="index.php?trang=themmoitheloai" method="POST">
        <div>
            <p>Tên thể loại</p>
            <input name="tenTheLoai" type="text">
        </div>

            <button>Thêm</button>
        </div>
    </form>
</body>
</html>