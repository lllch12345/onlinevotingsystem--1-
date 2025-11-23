<?php
session_start();
include("connect.php");

if(!isset($_SESSION['userdata'])){
    die("Not logged in");
}

$voter_id = $_SESSION['userdata']['id'];
$pool_id = $_SESSION['selected_pool'] ?? 0;

if($pool_id == 0){
    die("No pool selected");
}

// Find voted candidate in this pool
$check = mysqli_query($connect, "
    SELECT candidate_id 
    FROM vote_record 
    WHERE voter_id='$voter_id' AND pool_id='$pool_id'
");

if(mysqli_num_rows($check) == 0){
    die("No vote found");
}

$row = mysqli_fetch_assoc($check);
$candidate_id = $row['candidate_id'];

// 1. Delete vote record
mysqli_query($connect, "
    DELETE FROM vote_record 
    WHERE voter_id='$voter_id' AND pool_id='$pool_id'
");

// 2. Decrease candidate vote count
mysqli_query($connect, "
    UPDATE user 
    SET votes = votes - 1 
    WHERE id='$candidate_id'
");

// Redirect back
header("Location: ../routes/dashboard.php");
exit;
