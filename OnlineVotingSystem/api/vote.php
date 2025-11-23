<?php
session_start();
include("connect.php");

if(!isset($_SESSION['userdata'])){
    die("Not logged in");
}

$uid = (int)$_SESSION['userdata']['id'];
$gid = isset($_POST['gid']) ? (int)$_POST['gid'] : 0;

if($gid == 0){
    die("Invalid candidate");
}


$candidate_q = mysqli_query($connect, "SELECT pool_id FROM user WHERE id='$gid'");
$candidate = mysqli_fetch_assoc($candidate_q);

if(!$candidate || empty($candidate['pool_id'])){
    die("Candidate has no pool");
}

$pool_id = (int)$candidate['pool_id'];


$check = mysqli_query($connect,
    "SELECT id FROM vote_record WHERE voter_id='$uid' AND pool_id='$pool_id'"
);

if(mysqli_num_rows($check) > 0){
    die("Already voted in this pool");
}


mysqli_query($connect, "UPDATE user SET votes = votes + 1 WHERE id='$gid'");


mysqli_query($connect,
    "INSERT INTO vote_record (voter_id, candidate_id, pool_id)
     VALUES ('$uid','$gid','$pool_id')"
);

header("Location: ../routes/dashboard.php");
exit;
?>
