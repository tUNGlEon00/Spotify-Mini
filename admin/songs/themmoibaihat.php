<?php
    include(__DIR__ . '/../../connect.php');
    if(isset($_POST['tenBaiHat']) && 
       isset($_POST['thoiLuong']) &&
       isset($_POST['nam']) &&
       isset($_POST['gioiThieu']) &&
       isset($_POST['theLoai']) &&
       isset($_POST['caSi']) &&
       isset($_POST['linkNhac']) 
       ){
        $tenBaiHat = $_POST['tenBaiHat'];
        $thoiLuong = $_POST['thoiLuong'];
        $nam = $_POST['nam'];
        $gioiThieu = $_POST['gioiThieu'];
        $theLoai = $_POST['theLoai'];
        $caSi = $_POST['caSi'];
        $linkNhac = $_POST['linkNhac'];
        if(!empty($tenBaiHat) &&
           !empty($thoiLuong) &&
           !empty($nam) &&
           !empty($gioiThieu) &&
           !empty($theLoai) &&
           !empty($caSi) &&
           !empty($linkNhac)){

            // người dùng nhập đủ thông tin
            ###### Bắt đầu xử lý thêm ảnh
            // Xử lý ảnh
            $target_dir = __DIR__ . '/../../image/';
            $target_file = $target_dir .basename($_FILES["fileToUpload"] ["name"]);
            $cover_path = 'image/' . basename($_FILES["fileToUpload"]["name"]);

            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Kiểm tra xem file ảnh có hợp lệ không
            if(isset($_POST["submit"])){
                $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                if($check!==false){
                    $uploadOk = 1;
                } else {
                    echo "File không phải ảnh.";
                    $uploadOk = 0;
                }
            }

            // Kiểm tra nếu file đã tồn tại
            if(file_exists($target_file)){
                echo "File này đã tồn tại trên hệ thống";
                $uploadOk = 2;
            }

            // Kiểm tra kích thước file
            // if ($_FILES["fileToUpload"]["size"] > 500000) {
            //     echo "File quá lớn";
            //     $uploadOk = 0;
            // }

            // Cho phép các định dạng file ảnh nhất định
            if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                && $imageFileType != "gif") {
                    echo "Chỉ những file JPG, JPEG, PNG & GIF mới được chấp nhận.";
                    $uploadOk = 0;
                }

            ###### Kết thúc xử lý ảnh
            if($uploadOk == 0){
                echo "File của bạn chưa được tải lên";
            }    
            else {
                if(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"],$target_file)) {
                    #code cũ
                   $sqlSong = "INSERT INTO `songs`(`title`, `duration_seconds`, `release_year`, `description`, `audio_path`, `cover_path`, `created_at`, `artist_id`)
                   VALUES('$tenBaiHat','$thoiLuong','$nam','$gioiThieu','$linkNhac','$cover_path', current_timestamp, '$caSi')";

                   if(mysqli_query($conn, $sqlSong)){
                      $song_id = mysqli_insert_id($conn);
                      $sqlSongTheLoai = "INSERT INTO `song_genres`(`song_id`, `genre_id`)
                      VALUES('$song_id', '$theLoai')";
                      if(mysqli_query($conn, $sqlSongTheLoai)){
                        header("location: index.php?trang=baihat");
                      }
                   }
                   else{
                     echo "thêm không thành công!";
                   }
                }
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
    <style>
        form {
            width: 30%;
            margin: 20px auto;
            padding: 20px;
            background-color: antiquewhite;
        }
    </style>
</head>
<body>
    <h1>Thêm mới bài hát</h1>
    <form action="index.php?trang=themmoibaihat" method="POST" enctype="multipart/form-data">
        <div>
            <p>Tên bài hát</p>
            <input name="tenBaiHat" type="text">
        </div>
        <div>
            <p>Thời lượng</p>
            <input name="thoiLuong" type="number">
        </div>
        <div>
            <p>Năm</p>
            <input name="nam" type="number">
        </div>
        <div>
            <p>Giới thiệu</p>
            <textarea name="gioiThieu"></textarea>
        </div>
        <div>
            <p>Thể loại</p>
            <select name="theLoai" id="">
                <?php
                $sqlTheLoai = "select * from genres";
                $ketQuaTheLoai = mysqli_query($conn, $sqlTheLoai);
                while($row = mysqli_fetch_assoc($ketQuaTheLoai)){
                ?>    
                <option value="<?php echo $row['id'] ?>"><?php echo $row['name'] ?></option>
                <?php } ?>
            </select> 
        </div>
        <div>
            <p>Ca sĩ</p>
            <select name="caSi" id="">
                <?php 
                  $sqlCaSi = "select * from artists";
                  $ketQuaCaSi = mysqli_query($conn, $sqlCaSi);
                  while($row = mysqli_fetch_assoc($ketQuaCaSi)){
                    ?>
                    <option value="<?php echo $row['id'] ?>"><?php echo $row['name'] ?></option>
                    <?php } ?>
            </select>        
        </div>
        <div>
            <p>Link Nhạc</p>
            <input name="linkNhac" type="text">
        </div>
        <div>
            <p>Ảnh bìa</p>
            <input name="fileToUpload" type="file">
        </div>
        <div>
           <button>Thêm</button>
        </div>
    </form>
</body>
</html>