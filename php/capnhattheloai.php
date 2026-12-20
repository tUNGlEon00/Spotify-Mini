<?php
include('connect.php'); 
    $id = $_GET['id'];
    $sqlTheLoai = "select * from the_loai where id = $id";
    // echo $sqlTaiKhoan;    
    $ketQua = mysqli_query($conn, $sqlTheLoai);
    $theLoai = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['tenTheLoai'])){
            $tenTheLoai = $_POST['tenTheLoai'];
            if(!empty($tenTheLoai)){
                $sql = "UPDATE `the_loai` 
                SET `ten_the_loai`='$tenTheLoai' 
                WHERE `id`='$id'";
                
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
    <h1>Cập nhật thể loại</h1>
    <form action="index.php?trang=capnhattheloai&id=<?php echo $id ?>" method="POST">
        <div>
            <p>Tên thể loại</p>
            <input name="tenTheLoai" value="<?php echo $theLoai['ten_the_loai'] ?>" type="text">
        </div>
    
        <div>
            <button>Cập Nhật</button>
        </div>
    </form>
</body>
</html>