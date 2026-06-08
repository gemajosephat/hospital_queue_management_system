<?php
session_start();
include("database.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$check = mysqli_query($conn, "SELECT * FROM queues WHERE user_id='$user_id' AND status='waiting'");

if(mysqli_num_rows($check) > 0){
    $row = mysqli_fetch_assoc($check);
    $queueNumber = $row['queue_number'];
    $status = $row['status'];
} else {
    $setting = mysqli_query($conn, "SELECT * FROM system_settings LIMIT 1");
    $data = mysqli_fetch_assoc($setting);

    $prefix = $data['queue_prefix'];
    $current = $data['current_number'];
    $newNumber = $current + 1;

    $queueNumber = $prefix . str_pad($newNumber, 3, "0", STR_PAD_LEFT);

    mysqli_query($conn, "UPDATE system_settings SET current_number='$newNumber' WHERE id=1");
    mysqli_query($conn, "INSERT INTO queues (user_id, queue_number, status) VALUES ('$user_id', '$queueNumber', 'waiting')");
    $status = "waiting";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Queue Number</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<div class="queue-container" style="display:flex; justify-content:center; align-items:center; min-height:100vh;">
    <div class="queue-card" style="background:white; padding:40px; border-radius:15px; text-align:center; box-shadow:0 5px 15px rgba(0,0,0,0.1); width:100%; max-width:400px;">
        <div class="queue-header">
            <h1>Medical Center</h1>
            <p>Hospital Queue Management System</p>
        </div>
        <i class="fa-solid fa-ticket queue-icon" style="font-size:4rem; color:#0057d8; margin:20px 0;"></i>
        <h2>Your Queue Number</h2>
        <div class="queue-number" style="font-size:3rem; font-weight:bold; color:#2ecc71; margin:10px 0;">
            <?php echo $queueNumber; ?>
        </div>
        <p class="queue-message">Please wait until your number is called.</p>
        <div class="queue-info" style="display:flex; justify-content:space-around; margin:20px 0;">
            <div class="info-box">
                <h3>Status</h3>
                <span style="text-transform: capitalize; font-weight:bold; color:#0057d8;"><?php echo $status; ?></span>
            </div>
            <div class="info-box">
                <h3>Date</h3>
                <span>Today</span>
            </div>
        </div>
        <div class="queue-actions">
            <a href="patient_dashboard.php" class="btn btn-primary" style="text-decoration:none; display:inline-block; width:100%;">Go Back to Dashboard</a>
        </div>
    </div>
</div>
</body>
</html>