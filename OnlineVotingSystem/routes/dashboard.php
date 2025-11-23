<?php
session_start();
include("../api/connect.php");

if(!isset($_SESSION['userdata'])){
    header("location:../");
    exit;
}

$uid = (int)$_SESSION['userdata']['id'];

// Refresh user data
$user_query = mysqli_query($connect, "SELECT * FROM user WHERE id='$uid'");
$userdata = mysqli_fetch_assoc($user_query);
$_SESSION['userdata'] = $userdata;

// ================= POOL SYSTEM =================
// Load all pools
$pools = [];
$pools_result = mysqli_query($connect, "SELECT * FROM voting_pool ORDER BY title ASC");
if($pools_result){
    while($row = mysqli_fetch_assoc($pools_result)){
        $pools[] = $row;
    }
}

// Selected pool
if(isset($_GET['pool_id'])){
    $_SESSION['selected_pool'] = (int)$_GET['pool_id'];
}
$selected_pool = $_SESSION['selected_pool'] ?? 0;

// Fetch candidates by pool
if($selected_pool > 0){
    $groups = mysqli_query($connect,
        "SELECT * FROM user WHERE role=2 AND pool_id='$selected_pool'"
    );
} else {
    $groups = mysqli_query($connect,
        "SELECT * FROM user WHERE role=2"
    );
}

$groupsdata = [];
if($groups){
    $groupsdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);
}

// Status label
$status = ($userdata['status'] == 0)
    ? "<span style='color:red;font-weight:bold;'>Not Voted</span>"
    : "<span style='color:green;font-weight:bold;'>Voted</span>";
?>
<!DOCTYPE html>
<html>
<head>
<title>Voting Page</title>
<style>
body{margin:0;font-family:Arial,sans-serif;background:#FFF3E0;}
.header{position:relative;text-align:center;padding:20px 0 10px;}
.header h1{margin:0;font-size:28px;}
.logout-btn{position:absolute;right:30px;top:20px;background:#E67E22;color:white;padding:12px 30px;border:none;border-radius:12px;font-size:18px;cursor:pointer;}
.container{display:flex;justify-content:space-between;padding:20px 40px;}
.left-panel{width:28%;background:white;border-radius:15px;padding:20px;text-align:left;}
.right-panel{width:65%;background:white;border-radius:15px;padding:20px;}
.candidate{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:1px solid #ddd;padding:15px 0;min-height:140px;}
.vote-btn{background:#E67E22;color:white;padding:8px 18px;border:none;border-radius:8px;cursor:pointer;}
.voted-btn{background:gray;color:white;padding:8px 18px;border:none;border-radius:8px;}
.reset-btn{margin-top:6px;background:#c0392b;color:white;padding:6px 15px;border:none;border-radius:8px;cursor:pointer;}
.notice{color:red;font-weight:bold;margin-bottom:10px;}
</style>
</head>
<body>

<div class="header">
    <h1>Voting Page</h1>
    <a href="logout.php"><button class="logout-btn">Logout</button></a>
</div>

<div class="container">

<div class="left-panel">
    <img src="../uploads/<?php echo $userdata['photo']; ?>" width="120"><br>
    <b>Name:</b> <?php echo $userdata['name']; ?><br><br>
    <b>ID:</b> <?php echo $userdata['studentid']; ?><br><br>


    <form method="GET">
        <b>Choose Voting Pool:</b><br>
        <select name="pool_id" onchange="this.form.submit()">
            <option value="0">-- All Pools --</option>
            <?php foreach($pools as $p){ ?>
            <option value="<?php echo $p['id']; ?>" <?php if($selected_pool==$p['id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($p['title']); ?>
            </option>
            <?php } ?>
        </select>
    </form>
</div>

<div class="right-panel">
<h2>Vote Candidates</h2>

<?php if($selected_pool == 0){ ?>
<div class="notice">You are viewing All Pools. Please select a specific pool before voting.</div>
<?php } ?>

<?php foreach($groupsdata as $group){ ?>
<div class="candidate">

<div>
<b><?php echo $group['name']; ?></b><br>
Votes: <?php echo $group['votes']; ?><br>
Info: <?php echo $group['info']; ?><br><br>

<?php
// Determine voted candidate for this pool
$votedCandidateId = null;
if($selected_pool > 0){
    $checkVote = mysqli_query($connect,
        "SELECT candidate_id FROM vote_record WHERE voter_id='$uid' AND pool_id='$selected_pool'"
    );
    if($checkVote && mysqli_num_rows($checkVote) > 0){
        $rowVote = mysqli_fetch_assoc($checkVote);
        $votedCandidateId = $rowVote['candidate_id'];
    }
}

if($votedCandidateId === null){
    if($selected_pool == 0){
?>
        <button class="vote-btn" onclick="alert('Please select a specific pool before voting.'); return false;">Vote</button>
<?php
    } else {
?>
        <form method="POST" action="../api/vote.php">
            <input type="hidden" name="gid" value="<?php echo $group['id']; ?>">
            <button class="vote-btn">Vote</button>
        </form>
<?php
    }
} else {
    if($votedCandidateId == $group['id']){
?>
        <form method="POST" action="../api/reset_vote.php">
            <button class="reset-btn">Reset Vote</button>
        </form>
<?php
    } else {
?>
        <button class="voted-btn" disabled>Voted</button>
<?php
    }
}
?>
</div>

<div>
<img src="../uploads/<?php echo $group['photo']; ?>" width="90" height="90" style="border-radius:10px;">
</div>

</div>
<?php } ?>

</div>
</div>
</body>
</html>