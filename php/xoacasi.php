<?php
    include("connect.php");
    $id = $_GET['id'];
    $sql ="DELETE FROM `ca_si` where id = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=casi");
?>