<?php
    include("connect.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }

        a{
            text-decoration: none;
        }

        .xoa{
            color: red;
        }
    </style>
</head>
<body>
    <a href="index.php?trang=themmoialbum">Thêm mới</a>
    <h1>Danh sách album</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên album</th>
            <th>Ngày phát hành</th>
            <th>Chức năng</th>
        </tr>
        <?php
            $sql = "select * from album";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_album'] ?></td>
            <td><?php echo $row['ngay_phat_hanh'] ?></td>
            <td>
                <a class="capnhat" href="index.php?trang=capnhatalbum&id=<?php echo $row['id'] ?>">Cập Nhật</a>
                <a class="xoa" href="index.php?trang=xoaalbum&id=<?php echo $row['id'] ?>">Xóa</a>   
            </td>
        </tr>
        <?php 
            }   
        ?>
    </table>
</body>
</html>