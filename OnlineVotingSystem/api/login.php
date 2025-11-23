<?php
session_start();
include("connect.php");

$studentid = $_POST['studentid'];
$password  = $_POST['password'];
$role      = $_POST['role'];


$check = mysqli_query($connect,
"SELECT * FROM user 
 WHERE studentid='$studentid' 
 AND password='$password' 
 AND role='$role'");

if(mysqli_num_rows($check) > 0){

    $userdata = mysqli_fetch_assoc($check);
    $_SESSION['userdata'] = $userdata;


    if($role == 0){
        header("Location: ../routes/admin_dashboard.php");
    } else {
        header("Location: ../routes/dashboard.php");
    }
    exit;

}else{
    echo "<script>
        alert('Invalid login or role mismatch');
        window.location='../index.php';
    </script>";
}
?>
