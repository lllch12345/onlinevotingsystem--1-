<?php
session_start();
include("connect.php");

$cid = $_POST['cid'];

mysqli_query($connect, "DELETE FROM user WHERE id='$cid' AND role=2");

header("Location: ../routes/admin_dashboard.php");
