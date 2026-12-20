
<?php
    include(__DIR__ . '/../../connect.php');

    $id = $_GET['id'];

    // Lấy thông tin bài hát hiện tại
    $sql = "SELECT s.*, sg.genre_id
            FROM songs AS s
            LEFT JOIN song_genres AS sg ON s.id = sg.song_id
            WHERE s.id = '$id'";

    $ketQua = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($ketQua);

    if (!$row) {
        die("Không tìm thấy bài hát!");
    }

    if(isset($_POST['tenBaiHat']) &&
       isset($_POST['thoiLuong']) &&
       isset($_POST['nam']) &&
       isset($_POST['gioiThieu']) &&
       isset($_POST['theLoai']) &&
       isset($_POST['caSi']) &&
       isset($_POST['linkNhac'])) {

        $tenBaiHat = mysqli_real_escape_string($conn, $_POST['tenBaiHat']);
        $thoiLuong = $_POST['thoiLuong'];
        $nam = $_POST['nam'];
        $gioiThieu = mysqli_real_escape_string($conn, $_POST['gioiThieu']);
        $theLoai = $_POST['theLoai'];
        $caSi = $_POST['caSi'];
        $linkNhac = mysqli_real_escape_string($conn, $_POST['linkNhac']);

        if(!empty($tenBaiHat) &&
           !empty($thoiLuong) &&
           !empty($nam) &&
           !empty($gioiThieu) &&
           !empty($theLoai) &&
           !empty($caSi) &&
           !empty($linkNhac)) {

            // Giữ ảnh cũ nếu người dùng không chọn ảnh mới
            $cover_path = $row['cover_path'];

            // Xử lý ảnh mới nếu có
            if(isset($_FILES['fileToUpload']) &&
               $_FILES['fileToUpload']['error'] == 0) {

                $target_dir = __DIR__ . '/../../image/';
                $tenFile = basename($_FILES['fileToUpload']['name']);
                $target_file = $target_dir . $tenFile;

                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                if($imageFileType == "jpg" ||
                   $imageFileType == "jpeg" ||
                   $imageFileType == "png" ||
                   $imageFileType == "gif") {

                    if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $target_file)) {
                        $cover_path = 'image/' . $tenFile;
                    } else {
                        echo "Tải ảnh lên không thành công!";
                    }

                } else {
                    echo "Chỉ chấp nhận ảnh JPG, JPEG, PNG và GIF!";
                }
            }

            // Cập nhật bảng songs
            $sqlSong = "UPDATE songs SET
                        title = '$tenBaiHat',
                        duration_seconds = '$thoiLuong',
                        release_year = '$nam',
                        description = '$gioiThieu',
                        audio_path = '$linkNhac',
                        cover_path = '$cover_path',
                        artist_id = '$caSi'
                        WHERE id = '$id'";

            if(mysqli_query($conn, $sqlSong)) {

                // Cập nhật thể loại bài hát
                $sqlXoaTheLoai = "DELETE FROM song_genres
                                  WHERE song_id = '$id'";

                mysqli_query($conn, $sqlXoaTheLoai);

                $sqlSongTheLoai = "INSERT INTO song_genres(song_id, genre_id)
                                   VALUES('$id', '$theLoai')";

                if(mysqli_query($conn, $sqlSongTheLoai)) {
                    header("location: index.php?trang=baihat");
                    exit;
                }

            } else {
                echo "Cập nhật không thành công!";
            }

        } else {
            echo "Vui lòng nhập đầy đủ thông tin!";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật bài hát</title>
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
    <h1>Cập nhật bài hát</h1>

    <form action="" method="POST" enctype="multipart/form-data">

        <div>
            <p>Tên bài hát</p>
            <input name="tenBaiHat" type="text"
                   value="<?php echo htmlspecialchars($row['title']); ?>">
        </div>

        <div>
            <p>Thời lượng</p>
            <input name="thoiLuong" type="number"
                   value="<?php echo $row['duration_seconds']; ?>">
        </div>

        <div>
            <p>Năm</p>
            <input name="nam" type="number"
                   value="<?php echo $row['release_year']; ?>">
        </div>

        <div>
            <p>Giới thiệu</p>
            <textarea name="gioiThieu"><?php echo htmlspecialchars($row['description']); ?></textarea>
        </div>

        <div>
            <p>Thể loại</p>
            <select name="theLoai">
                <?php
                    $sqlTheLoai = "SELECT * FROM genres";
                    $ketQuaTheLoai = mysqli_query($conn, $sqlTheLoai);

                    while($genre = mysqli_fetch_assoc($ketQuaTheLoai)) {
                ?>
                    <option value="<?php echo $genre['id']; ?>"
                        <?php if($genre['id'] == $row['genre_id']) echo 'selected'; ?>>
                        <?php echo $genre['name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <p>Ca sĩ</p>
            <select name="caSi">
                <?php
                    $sqlCaSi = "SELECT * FROM artists";
                    $ketQuaCaSi = mysqli_query($conn, $sqlCaSi);

                    while($artist = mysqli_fetch_assoc($ketQuaCaSi)) {
                ?>
                    <option value="<?php echo $artist['id']; ?>"
                        <?php if($artist['id'] == $row['artist_id']) echo 'selected'; ?>>
                        <?php echo $artist['name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <p>Link nhạc</p>
            <input name="linkNhac" type="text"
                   value="<?php echo htmlspecialchars($row['audio_path']); ?>">
        </div>

        <div>
            <p>Ảnh bìa hiện tại</p>
            <img src="../<?php echo htmlspecialchars($row['cover_path']); ?>"
                 width="100" alt="Ảnh bìa">
        </div>

        <div>
            <p>Chọn ảnh bìa mới (nếu muốn)</p>
            <input name="fileToUpload" type="file">
        </div>

        <div>
            <button type="submit">Cập nhật</button>
        </div>

    </form>
</body>
</html>
hãy thiết kế cho tôi bài báo cáo về xây dựng trang web nghe nhạc tên là spotify-mini với các yêu cầu sau: báo cáo word có độ dài khoảng 30 trang