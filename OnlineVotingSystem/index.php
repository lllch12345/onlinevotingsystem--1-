<!DOCTYPE html>
<html>
<head>
    <title>HKMU Online Voting System</title>
    <link rel="stylesheet" href="css/stylesheet.css">
</head>

<body style="background:#FFF3E0; font-family: Arial, sans-serif;">

<center>
    <div id="headerSection">
        <h1>HKMU Online Voting System</h1>
    </div>
    <hr>

    <div id="bodySection">
        <form action="api/login.php" method="POST">

            <h2>Login</h2>

            <input type="number" name="studentid" placeholder="Enter student id" required><br><br>

            <input type="password" name="password" placeholder="Enter password" required><br><br>

            <!-- ✅ ROLE DROPDOWN (THIS WAS MISSING) -->
            <select name="role" required style="padding:8px;width:200px;border-radius:6px;">
                <option value="">-- Select Role --</option>
                <option value="1">Voter</option>
                <option value="0">Admin</option>
            </select>

            <br><br>

            <button type="submit" style="
                padding:8px 20px;
                border-radius:8px;
                background:#E67E22;
                color:white;
                border:none;
                font-weight:bold;
                cursor:pointer;
            ">Login</button>

            <br><br>

            New user? <a href="routes/register.html">Register here</a>

        </form>
    </div>
</center>

</body>
</html>
