<?php
include('connect.php'); 
    if(isset($_POST['tenCaSi'])){
            $tenCaSi = $_POST['tenCaSi'];
            if(!empty($tenCaSi)){
                $sql = "INSERT INTO `ca_si`(`ten_ca_si`) VALUES ('$tenCaSi')";
                
                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=casi");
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
    <h1>Thêm mới ca sĩ</h1>
    <form action="index.php?trang=themmoicasi" method="POST">
        <div>
            <p>Tên ca sĩ</p>
            <input name="tenCaSi" type="text">
        </div>

            <button>Thêm</button>
        </div>
    </form>
</body>
</html>