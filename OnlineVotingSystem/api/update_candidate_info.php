<?php
session_start();
include("connect.php");


if(!isset($_SESSION['userdata']) || $_SESSION['userdata']['role'] != 0){
    header("location:../");
    exit;
}

$cid = $_POST['cid'];
$info = mysqli_real_escape_string($connect, $_POST['info']);

mysqli_query($connect, "UPDATE user SET info='$info' WHERE id='$cid'");

header("Location: ../routes/admin_dashboard.php");
exit;
?>
