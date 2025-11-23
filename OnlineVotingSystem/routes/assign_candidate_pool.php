<?php
session_start();
include("../api/connect.php");

if(!isset($_SESSION['userdata']) || $_SESSION['userdata']['role'] != 0){
    die("Access Denied");
}

echo "<h3>DEBUG POOLS</h3>";
$test = mysqli_query($connect, "SELECT * FROM voting_pool");
while($row = mysqli_fetch_assoc($test)){
    print_r($row);
}
exit;


/* CREATE POOL */
if(isset($_POST['create_pool'])){
    $name = $_POST['new_pool_name'];
    $desc = $_POST['new_pool_desc'];
    mysqli_query($connect, "INSERT INTO voting_pool (pool_name, description) VALUES ('$name','$desc')");
    header("Location: assign_candidate_pool.php");
    exit;
}

/* ASSIGN POOL */
if(isset($_POST['assign'])){
    $cid = $_POST['candidate_id'];
    $pid = $_POST['pool_id'];
    mysqli_query($connect, "UPDATE user SET pool_id='$pid' WHERE id='$cid'");
    header("Location: assign_candidate_pool.php?done=1");
    exit;
}

/* FETCH DATA SAFELY */
$pools_result = mysqli_query($connect, "SELECT id, title FROM voting_pool");
$candidates_result = mysqli_query($connect, "SELECT id, name FROM user WHERE role=2");
?>

<h2>Assign Candidate To Pool</h2>

<?php if(isset($_GET['done'])){ ?>
<p style="color:green;"> Assigned successfully</p>
<?php } ?>

<form method="POST">

Candidate:
<select name="candidate_id" required>
<?php while($c = mysqli_fetch_assoc($candidates_result)){ ?>
<option value="<?php echo $p['id']; ?>">
    <?php echo $p['title']; ?>
</option>
<?php } ?>
</select>

<br><br>

Pool:
<select name="pool_id" required>
<option value="" disabled selected>-- Select Pool --</option>
<?php while($p = mysqli_fetch_assoc($pools_result)){ ?>
<option value="<?php echo $p['id']; ?>"><?php echo $p['pool_name']; ?></option>
<?php } ?>
</select>

<br><br>
<button type="submit" name="assign">Assign</button>

</form>
