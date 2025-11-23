<?php
session_start();
include("connect.php");


if(!isset($_SESSION['userdata']) || $_SESSION['userdata']['role'] != 0){
    header("location:../index.php");
    exit;
}

if(!isset($_POST['name'], $_POST['info'], $_POST['title'])){
    die("Missing Data");
}

$name = mysqli_real_escape_string($connect, $_POST['name']);
$info = mysqli_real_escape_string($connect, $_POST['info']);
$poolTitle = mysqli_real_escape_string($connect, trim($_POST['title']));

// ================= IMAGE UPLOAD =================
$photo = $_FILES['photo']['name'];
$tmp   = $_FILES['photo']['tmp_name'];

if($photo == ""){
    die("Image required");
}

$path = "../uploads/" . $photo;
if(!move_uploaded_file($tmp, $path)){
    die("Failed to upload image");
}

// ================= HANDLE POOL =================
// 1. Check if pool exists
$checkPool = mysqli_query($connect, "SELECT id FROM voting_pool WHERE title = '$poolTitle'");

if(mysqli_num_rows($checkPool) > 0){
    $rowPool = mysqli_fetch_assoc($checkPool);
    $pool_id = $rowPool['id'];
} else {
    // 2. Create new pool automatically
    mysqli_query($connect, "INSERT INTO voting_pool (title, description) VALUES ('$poolTitle','Auto created')");
    $pool_id = mysqli_insert_id($connect);
}

// ================= INSERT CANDIDATE =================
$sql = "INSERT INTO user (name, info, photo, role, votes, status, pool_id)
        VALUES ('$name', '$info', '$photo', 2, 0, 0, '$pool_id')";

$result = mysqli_query($connect, $sql);

if(!$result){
    die("Database error: " . mysqli_error($connect));
}


header("Location: ../routes/admin_dashboard.php");
exit;
?>
