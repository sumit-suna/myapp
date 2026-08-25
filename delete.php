<?php
include 'config.php';
$id = $_GET['id'];
$mysql = mysqli_query($con, "DELETE FROM `student` WHERE id='$id'");
header("location:student.php");
?>