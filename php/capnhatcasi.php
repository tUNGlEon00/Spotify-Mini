<?php
include('connect.php'); 
    $id = $_GET['id'];
    $sql = "select * from ca_si where id = $id";   
    $ketQua = mysqli_query($conn, $sql);
    $caSi = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['tenCaSi'])){
            $tenCaSi = $_POST['tenCaSi'];
            if(!empty($tenCaSi)){
                $sql = "UPDATE `ca_si` 
                SET `ten_ca_si`='$tenCaSi' 
                WHERE `id`='$id'";
                
                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=casi");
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
    <h1>Cập nhật ca sĩ</h1>
    <form action="index.php?trang=capnhatcasi&id=<?php echo $id ?>" method="POST">
        <div>
            <p>Tên ca sĩ</p>
            <input name="tenCaSi" value="<?php echo $caSi['ten_ca_si'] ?>" type="text">
        </div>
    
        <div>
            <button>Cập Nhật</button>
        </div>
    </form>
</body>
</html>