<?php
session_start();
include("database.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$my_queue = mysqli_query($conn, "SELECT * FROM queues WHERE user_id='$user_id' AND status='waiting' ORDER BY id DESC LIMIT 1");

$ticket = "None";
$ahead = 0;
$serving = "None";

if(mysqli_num_rows($my_queue) > 0){
    $row = mysqli_fetch_assoc($my_queue);
    $ticket = $row['queue_number'];
    $current_id = $row['id'];
    
    $count_ahead = mysqli_query($conn, "SELECT COUNT(*) as total FROM queues WHERE status='waiting' AND id < '$current_id'");
    $res_ahead = mysqli_fetch_assoc($count_ahead);
    $ahead = $res_ahead['total'];
}

$now_serving = mysqli_query($conn, "SELECT queue_number FROM queues WHERE status='called' ORDER BY id DESC LIMIT 1");
if(mysqli_num_rows($now_serving) > 0){
    $res_serving = mysqli_fetch_assoc($now_serving);
    $serving = $res_serving['queue_number'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Status</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<div class="status-container" style="padding:40px; display:flex; justify-content:center;">
    <div class="status-card" style="background:white; max-width:600px; width:100%; padding:30px; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.05); text-align:center;">
        <img src="60423724.jpg" class="status-logo" onerror="this.src='logo_17178225.png'" style="width:70px; border-radius:50%;">
        <h1>Queue Position Status</h1>
        <p>Track live alignment metrics safely.</p>
        
        <div class="status-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin:20px 0;">
            <div class="status-box" style="background:#eaf3ff; padding:15px; border-radius:10px;">
                <h3>Your Queue</h3>
                <span style="font-size:24px; font-weight:bold; color:#0057d8;"><?php echo $ticket; ?></span>
            </div>
            <div class="status-box" style="background:#eaf3ff; padding:15px; border-radius:10px;">
                <h3>Now Serving</h3>
                <span style="font-size:24px; font-weight:bold; color:#2ecc71;"><?php echo $serving; ?></span>
            </div>
            <div class="status-box" style="background:#eaf3ff; padding:15px; border-radius:10px;">
                <h3>People Ahead</h3>
                <span style="font-size:24px; font-weight:bold; color:#e67e22;"><?php echo $ahead; ?></span>
            </div>
            <div class="status-box" style="background:#eaf3ff; padding:15px; border-radius:10px;">
                <h3>Est. Wait Time</h3>
                <span style="font-size:24px; font-weight:bold; color:#9b59b6;"><?php echo ($ahead * 5) . " Mins"; ?></span>
            </div>
        </div>
        <a href="patient_dashboard.php" class="btn btn-success" style="text-decoration:none; display:inline-block; width:100%;">Return to Dashboard</a>
    </div>
</div>
</body>
</html>