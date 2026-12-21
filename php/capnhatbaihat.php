<?php
include('connect.php'); 
    $id = $_GET['id'];
    $sqlbaiHat = "select * from bai_hat where id = $id";    
    $ketQua = mysqli_query($conn, $sqlbaiHat);
    $taiKhoan = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['tenBaiHat'])
        && isset($_POST['caSi'])
        && isset($_POST['album'])
        && isset($_POST['theLoai'])
        && isset($_POST['thoiLuong'])
        && isset($_POST['ngayPhatHanh']))
        {
        $tenBaiHat = $_POST['tenBaiHat'];
        $caSi = $_POST['caSi'];
        $album = $_POST['album'];
        $theLoai = $_POST['theLoai'];
        $thoiLuong = $_POST['thoiLuong'];
        $ngayPhatHanh = $_POST['ngayPhatHanh'];
        $linkNhac = $taiKhoan['link_nhac'];
        if(isset($_FILES['fileToUpload'])
        && $_FILES['fileToUpload']['error'] == 0){

        $tenFile = basename($_FILES['fileToUpload']['name']);

        $duongDan = __DIR__ . "/bai_hat/" . $tenFile;

        $linkNhac = "bai_hat/" . $tenFile;

        if(!move_uploaded_file(
            $_FILES['fileToUpload']['tmp_name'],
            $duongDan
        )){
            echo "Upload file thất bại!";
            exit;
        }
    }
        if(!empty($tenBaiHat)
                && !empty($caSi)
                && !empty($album)
                && !empty($theLoai)
                && !empty($thoiLuong)
                && !empty($ngayPhatHanh))
            {
                $sql = "UPDATE `bai_hat` 
                SET `ten_bai_hat`='$tenBaiHat',`ca_si_id`='$caSi',`album_id`='$album',`the_loai_id`='$theLoai',`thoi_luong`='$thoiLuong',`ngay_phat_hanh`='$ngayPhatHanh',`link_nhac`='$linkNhac'
                WHERE `id`='$id'";
                
                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=baihat");
                }
                else{
                    echo "sửa không thành công!";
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
    <h1>Cập nhật bài hát</h1>
    <form action="index.php?trang=capnhatbaihat&id=<?php echo $id ?>"
    method="POST"
    enctype="multipart/form-data">
        <div>
            <p>Tên bài hát</p>
            <input name="tenBaiHat" type="text"
                value="<?php echo $taiKhoan['ten_bai_hat'] ?>">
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
    <p>Chọn nhạc mới (MP3)</p>
    <input name="fileToUpload"
            type="file"
            accept=".mp3,audio/mpeg">
        </div>
            <button>Cập Nhật</button>
        </div>
    </form>
</body>
</html>