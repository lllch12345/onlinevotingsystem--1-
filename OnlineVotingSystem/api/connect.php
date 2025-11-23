<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "Voting";
$port = 3306;

$connect = mysqli_connect($host, $user, $password, $database, $port);

if(!$connect){
    die("Connection failed: " . mysqli_connect_error());
}
?>
