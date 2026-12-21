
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

        img{
            width: 50%;
        }
    </style>
</head>
<body>
    <a href="index.php?trang=themmoibaihat">Thêm mới</a>
    <h1>Danh sách bài hát</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên bài hát</th>
            <th> Ca sĩ</th>
            <th>Thuộc album</th>
            <th>Thuộc thể loại</th>
            <th>Thời lượng(giây)</th>
            <th>Ngày phát hành</th>
            <th>Link nhạc</th>
            <th>Chức năng</th>
        </tr>
        <?php
        include('connect.php'); 
            $sql = "select bh.*, cs.ten_ca_si, a.ten_album, tl.ten_the_loai
        from bai_hat bh
        join ca_si cs on bh.ca_si_id = cs.id
        join album a on bh.album_id = a.id
        join the_loai tl on bh.the_loai_id = tl.id
        order by bh.id ASC";
        // order by: lệnh yêu cầu sql sắp xếp dữ liệu 
        // ASC: sắp xếp theo thứ tự nhỏ đến lớn
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_bai_hat'] ?></td>
            <td><?php echo $row['ten_ca_si'] ?></td>
            <td><?php echo $row['ten_album'] ?></td>
            <td><?php echo $row['ten_the_loai'] ?></td>
            <td><?php echo $row['thoi_luong'] ?></td>
            <td><?php echo $row['ngay_phat_hanh'] ?></td>
            <td><?php echo $row['link_nhac'] ?></td>
            <td>
                <a href="index.php?trang=capnhatbaihat&id=<?php echo $row['id'] ?>">Cập nhật</a>
                <a class="xoa" href="index.php?trang=xoabaihat&id=<?php echo $row['id'] ?>">Xóa</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>