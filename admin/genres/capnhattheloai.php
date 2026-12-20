<?php
    include(__DIR__ . '/../../connect.php');
    $id = $_GET['id'];
    $sqlTheLoai = "select * from genres where id = $id";   
    $ketQua = mysqli_query($conn, $sqlTheLoai);
    $theLoai = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['tenTheLoai']) &&
       isset($_POST['moTa'])){
            $tenTheLoai = $_POST['tenTheLoai'];
            $moTa = $_POST['moTa'];
            if(!empty($tenTheLoai) &&
               !empty($moTa)){
                $sql = "UPDATE `genres` 
                SET `name`='$tenTheLoai', `description`='$moTa'
                WHERE `id`='$id'";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=theloai");
                }
                else{
                    echo "cập nhật không thành công!";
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
            <input name="tenTheLoai" value="<?php echo $theLoai['name'] ?>" type="text">
        </div>
        <div>
            <p>Mô tả</p>
            <input name="moTa" value="<?php echo $theLoai['description'] ?>" type="text">
        </div>
        <div>
           <button>Cập nhật</button>
        </div>
    </form>
</body>
</html>