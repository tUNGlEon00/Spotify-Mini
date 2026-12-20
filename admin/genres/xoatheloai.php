<?php
   include(__DIR__ . '/../../connect.php');
   $id = $_GET['id'];
   $sql = "DELETE FROM `genres` WHERE id = '$id'";
   mysqli_query($conn, $sql);
   header('location:index.php?trang=theloai');
?>   