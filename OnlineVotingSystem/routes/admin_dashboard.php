<?php
session_start();
include("../api/connect.php");

/* Prevent non-admin access */
if (!isset($_SESSION['userdata']) || $_SESSION['userdata']['role'] != 0) {
    header("location:../index.php");
    exit;
}


if(isset($_POST['delete_pool_id'])){
    $pid = (int)$_POST['delete_pool_id'];

    // Delete vote records under this pool
    mysqli_query($connect, "DELETE FROM vote_record WHERE pool_id='$pid'");

    // Unassign candidates from this pool
    mysqli_query($connect, "UPDATE user SET pool_id=NULL WHERE pool_id='$pid'");

    // Delete the pool
    mysqli_query($connect, "DELETE FROM voting_pool WHERE id='$pid'");

    header("Location: admin_dashboard.php");
    exit;
}

/* Fetch all pools */
$pools_q = mysqli_query($connect, "SELECT * FROM voting_pool ORDER BY title ASC");
$pools = mysqli_fetch_all($pools_q, MYSQLI_ASSOC);

/* Selected pool for chart */
$chart_pool = isset($_GET['chart_pool']) ? (int)$_GET['chart_pool'] : 0;

/* Fetch candidates for chart */
if ($chart_pool > 0) {
    $chart_q = mysqli_query($connect,
        "SELECT user.name, user.votes, voting_pool.title AS pool_title
         FROM user
         LEFT JOIN voting_pool ON user.pool_id = voting_pool.id
         WHERE user.role = 2 AND user.pool_id = $chart_pool
         ORDER BY user.id DESC"
    );
} else {
    $chart_q = mysqli_query($connect,
        "SELECT user.name, user.votes, voting_pool.title AS pool_title
         FROM user
         LEFT JOIN voting_pool ON user.pool_id = voting_pool.id
         WHERE user.role = 2
         ORDER BY user.id DESC"
    );
}
$chart_data = mysqli_fetch_all($chart_q, MYSQLI_ASSOC);

/* Fetch all candidates with pool name (KEEP ORIGINAL MANAGE FUNCTION) */
$cand_q = mysqli_query($connect,
    "SELECT user.*, voting_pool.title AS pool_title
     FROM user
     LEFT JOIN voting_pool ON user.pool_id = voting_pool.id
     WHERE user.role = 2
     ORDER BY user.id DESC"
);
$candidates = mysqli_fetch_all($cand_q, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../css/stylesheet.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="admin-header">
    <h1>Admin Dashboard</h1>
    <a href="logout.php">
        <button class="admin-logout-btn logout-btn">Logout</button>
    </a>
</div>

<div class="admin-container">

    <!-- RESULT BAR CHART (UNCHANGED) -->
    <div class="admin-box">
        <h2>Current Voting Result</h2>
        <form method="GET" style="margin-bottom:15px;">
            <label><b>Select Pool:</b></label>
            <select name="chart_pool" onchange="this.form.submit()">
                <option value="0">All Pools</option>
                <?php foreach($pools as $p){ ?>
                    <option value="<?php echo $p['id']; ?>" <?php if($chart_pool == $p['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($p['title']); ?>
                    </option>
                <?php } ?>
            </select>
        </form>
        <canvas id="resultChart"></canvas>
    </div>

    <!-- POOL MANAGEMENT (NEW - ADDED ONLY, NO OLD FUNCTION REMOVED) -->
    <div class="admin-box">
        <h2>Manage Pools</h2>
        <?php foreach($pools as $pool){ ?>
            <div style="border:1px solid #ccc;padding:10px;margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <b><?php echo htmlspecialchars($pool['title']); ?></b><br>
                    <small><?php echo htmlspecialchars($pool['description']); ?></small>
                </div>
                <form method="POST" onsubmit="return confirm('Delete this pool? This will remove its votes and unassign candidates.');">
                    <input type="hidden" name="delete_pool_id" value="<?php echo $pool['id']; ?>">
                    <button style="background:red;color:white;border:none;padding:6px 12px;border-radius:5px;">Delete</button>
                </form>
            </div>
        <?php } ?>
    </div>

    <!-- ADD CANDIDATE (REMAIN ORIGINAL FUNCTION) -->
    <div class="admin-box">
        <h2>Add Candidate</h2>
        <form action="../api/add_candidate.php" method="POST" enctype="multipart/form-data" class="admin-form">
            <input type="text" name="name" placeholder="Candidate Name" required>
            <textarea name="info" placeholder="Candidate Information"></textarea>
            <input type="text" name="title" placeholder="Pool Name" required>
            <input type="file" name="photo" required>
            <button type="submit" class="btn-add">Add Candidate</button>
        </form>
    </div>

    <!-- MANAGE CANDIDATES (FULL ORIGINAL CONTROLS KEPT) -->
    <div class="admin-box">
        <h2>Manage Candidates</h2>
        <?php foreach($candidates as $c){ ?>
        <div class="candidate-row">
            <img src="../uploads/<?php echo $c['photo']; ?>" class="candidate-thumb">
            <div class="candidate-admin-info">
                <strong><?php echo htmlspecialchars($c['name']); ?></strong><br>
                Votes: <?php echo (int)$c['votes']; ?><br>
                Info: <?php echo htmlspecialchars($c['info']); ?><br>
                <b>Current Pool:</b> <?php echo !empty($c['pool_title']) ? htmlspecialchars($c['pool_title']) : 'None'; ?><br><br>

                <form action="../api/update_candidate.php" method="POST">
                    <input type="hidden" name="cid" value="<?php echo $c['id']; ?>">
                    <textarea name="info"><?php echo htmlspecialchars($c['info']); ?></textarea>
                    <button class="btn-edit">Update Info</button>
                </form>

                <form action="../api/delete_candidate.php" method="POST">
                    <input type="hidden" name="cid" value="<?php echo $c['id']; ?>">
                    <button class="btn-delete">Delete</button>
                </form>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<script>
const ctx = document.getElementById('resultChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($chart_data,'name')); ?>,
        datasets: [{
            label: 'Votes',
            data: <?php echo json_encode(array_column($chart_data,'votes')); ?>,
            backgroundColor: '#E67E22'
        }]
    },
    options: {
        scales: {
            y: { beginAtZero:true, ticks:{ stepSize:1 } }
        }
    }
});
</script>
</body>
</html>
