<?php
include("connect.php");

if(isset($_POST['cid']) && isset($_POST['info'])){
    $cid = (int)$_POST['cid'];
    $info = mysqli_real_escape_string($connect, $_POST['info']);

    $query = mysqli_query($connect,
        "UPDATE `user` SET info='$info' WHERE id='$cid' AND role=2"
    );

    if($query){
        header("Location: ../routes/admin_dashboard.php");
    } else {
        echo "Update failed: " . mysqli_error($connect);
    }
} else {
    echo "Invalid request";
}
?>
