<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ride Sharing</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 800px; margin: 0 auto; }
        .welcome { background: #d4edda; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .logout { float: right; }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome">
            <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
            <p>You have successfully logged into the Ride Sharing System.</p>
            <a href="logout.php" class="logout">Logout</a>
            <div style="clear: both;"></div>
        </div>
        
        <h3>Available Rides</h3>
        <p>This is where available rides would be displayed.</p>
        
        <h3>Post a Ride</h3>
        <p>This is where you would post your available rides.</p>
    </div>
</body>
</html>
