
<?php
    include("connect.php");
    $id = $_GET['id'];
    $sql ="DELETE FROM `the_loai` where id = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=theloai");
?>