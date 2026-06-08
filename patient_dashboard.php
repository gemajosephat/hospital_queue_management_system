<?php
session_start();
include("database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient'){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$current_queue_num = "None";

$check_queue = mysqli_query($conn, "SELECT queue_number FROM queues WHERE user_id='$user_id' AND status != 'served' ORDER BY id DESC LIMIT 1");
if(mysqli_num_rows($check_queue) > 0){
    $q_row = mysqli_fetch_assoc($check_queue);
    $current_queue_num = $q_row['queue_number'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<header class="dashboard-header">
    <div class="logo-section">
        <img src="60423724.jpg" class="logo" onerror="this.src='logo_17178225.png'">
        <h2>Medical Center Queue System</h2>
    </div>
    <div class="user-info">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</header>

<section class="dashboard">
    <h1>Patient Dashboard</h1>
    <div class="dashboard-cards">
        <div class="card">
            <i class="fa-solid fa-ticket"></i>
            <h3>Take Queue Number</h3>
            <p>Generate your queue number instantly.</p>
            <a href="queue_number.php" class="btn btn-primary" style="display:inline-block; margin-top:10px; text-decoration:none;">Get Number</a>
        </div>

        <div class="card">
            <i class="fa-solid fa-clock"></i>
            <h3>Your Active Ticket</h3>
            <p>Track your waiting position.</p>
            <h2><?php echo $current_queue_num; ?></h2>
            <?php if($current_queue_num !== "None"): ?>
                <a href="queue_status.php" style="color:#0057d8; font-size:14px; display:block; margin-top:10px;">View Live Status</a>
            <?php endif; ?>
        </div>
    </div>
</section>
</body>
</html>