<?php
    include("connect.php");
    $id = $_GET['id'];
    $sql ="DELETE FROM `bai_hat` where id = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=baihat");
?>