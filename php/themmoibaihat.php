<?php
include("connect.php");

if(isset($_POST['submit'])){

    $tenBaiHat = $_POST['tenBaiHat'];
    $caSi = $_POST['caSi'];
    $album = $_POST['album'];
    $theLoai = $_POST['theLoai'];
    $thoiLuong = $_POST['thoiLuong'];
    $ngayPhatHanh = $_POST['ngayPhatHanh'];

    if(!empty($tenBaiHat)
        && !empty($caSi)
        && !empty($album)
        && !empty($theLoai)
        && !empty($thoiLuong)
        && !empty($ngayPhatHanh)
        && isset($_FILES['fileToUpload'])
        && $_FILES['fileToUpload']['error'] == 0){

        $tenFile = basename($_FILES['fileToUpload']['name']);

        $duongDan = __DIR__ . "/bai_hat/" . $tenFile;

        $linkNhac = "bai_hat/" . $tenFile;

        if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $duongDan)){

            $sql = "INSERT INTO bai_hat
            (ten_bai_hat, ca_si_id, album_id, the_loai_id, thoi_luong, ngay_phat_hanh, link_nhac)
            VALUES
            ('$tenBaiHat', '$caSi', '$album', '$theLoai', '$thoiLuong', '$ngayPhatHanh', '$linkNhac')";

            if(mysqli_query($conn, $sql)){
                header("location: index.php?trang=baihat");
                exit;
            }
            else{
                echo "Lỗi SQL: " . mysqli_error($conn);
            }

        }
        else{
            echo "Upload file thất bại!";
        }

    }
    else{
        echo "Vui lòng nhập đầy đủ thông tin và chọn file MP3!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm mới bài hát</title>
    <style>
        form{
            width: 30%;
            margin: 20px auto;
            padding: 20px;
            background-color: antiquewhite;
        }
    </style>
</head>
<body>
    <h1>Thêm mới Bài hát</h1>
    <form action="index.php?trang=themmoibaihat" method="POST" 
    enctype="multipart/form-data">
        <div>
            <p>Tên bài hát</p>
            <input name="tenBaiHat" type="text">
        </div>
        <div>
            <p>Ca sĩ</p>
            <select name="caSi">
                <?php
                    $sqlCaSi = "SELECT * FROM ca_si";
                    $ketQuaCaSi = mysqli_query($conn, $sqlCaSi);

                    while($row = mysqli_fetch_assoc($ketQuaCaSi)){
                ?>
                    <option value="<?php echo $row['id'] ?>">
                        <?php echo $row['ten_ca_si'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <p>Album</p>
            <select name="album">
                <?php
                    $sqlAlbum = "SELECT * FROM album";
                    $ketQuaAlbum = mysqli_query($conn, $sqlAlbum);

                    while($row = mysqli_fetch_assoc($ketQuaAlbum)){
                ?>
                    <option value="<?php echo $row['id'] ?>">
                        <?php echo $row['ten_album'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <p>Thể loại</p>
            <select name="theLoai">
                <?php
                    $sqlTheLoai = "SELECT * FROM the_loai";
                    $ketQuaTheLoai = mysqli_query($conn, $sqlTheLoai);

                    while($row = mysqli_fetch_assoc($ketQuaTheLoai)){
                ?>
                    <option value="<?php echo $row['id'] ?>">
                        <?php echo $row['ten_the_loai'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <p>Thời lượng (giây)</p>
            <input name="thoiLuong" type="number">
        </div>

        <div>
            <p>Ngày phát hành</p>
            <input name="ngayPhatHanh" type="date">
        </div>
        <div>
        <p>Link nhạc (MP3)</p>
        <input name="fileToUpload"
            type="file"
            accept=".mp3"
            required>
    </div>

        <div>
            <button name="submit" type="submit">Thêm</button>
        </div>

        <div>
</div>

    </form>
</body>
</html>