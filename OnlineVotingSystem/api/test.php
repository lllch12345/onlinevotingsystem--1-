<?php
$link = mysqli_connect("localhost", "root", "");
if($link){
    echo "MySQL connected successfully!";
} else {
    echo "Connection failed";
}
?>