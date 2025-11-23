<?php
include("connect.php");

if(isset($_POST['name'])){
    $name = $_POST['name'];
    $studentid = $_POST['studentid'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $role = $_POST['role'];

    $photo = $_FILES['photo']['name'];
    $tmp_name = $_FILES['photo']['tmp_name'];

    if($password != $cpassword){
        echo "<script>alert('Passwords do not match');window.location='../routes/register.html';</script>";
        exit();
    }

    move_uploaded_file($tmp_name, "../uploads/$photo");


    $sql = "INSERT INTO `user` 
            (name, studentid, password, photo, role, status, votes, voted_group)
            VALUES 
            ('$name','$studentid','$password','$photo','$role',0,0,0)";

    $insert = mysqli_query($connect, $sql);

    if($insert){
        echo "<script>alert('Registration successful');window.location='../index.php';</script>";
    } else {
        echo "Register Error: " . mysqli_error($connect);
    }
}
?>
