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
    <h1>Danh sách phim</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên bài hát</th>
            <th>Thời lượng</th>
            <th>Năm phát hành</th>
            <th>Giới thiệu</th>
            <th>Ca sĩ</th>
            <th>Thể loại</th>
            <th>Link nhạc</th>
            <th>Ảnh bìa</th>
            <th>Chức năng</th>
        </tr>
        <?php
            include(__DIR__ . '/../../connect.php');
            $sql = "SELECT
                        s.*,
                        a.name AS artist_name,
                        g.name AS genre_name

                    FROM songs AS s

                    INNER JOIN artists AS a
                        ON s.artist_id = a.id

                    INNER JOIN song_genres AS sg
                        ON s.id = sg.song_id

                    INNER JOIN genres AS g
                        ON sg.genre_id = g.id;";
            $ketQua = mysqli_query($conn, $sql);


            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['title'] ?></td>
            <td><?php echo $row['duration_seconds'] ?></td>
            <td><?php echo $row['release_year'] ?></td>
            <td><?php echo $row['description'] ?></td>
            <td><?php echo $row['artist_name'] ?></td>
            <td><?php echo $row['genre_name'] ?></td>
            <td><?php echo $row['audio_path'] ?></td>
            <td><img src="../<?php echo $row['cover_path'] ?>" alt=""></td>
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