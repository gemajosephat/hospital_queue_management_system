<?php
session_start();
include("database.php");

if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if($action == 'call') {
        mysqli_query($conn, "UPDATE queues SET status='called' WHERE id='$id'");
    } elseif($action == 'serve') {
        mysqli_query($conn, "UPDATE queues SET status='served' WHERE id='$id'");
    }
    header("Location: doctor_dashboard.php");
    exit();
}

// REST endpoints used for background intervals
$next = mysqli_query($conn, "SELECT * FROM queues WHERE status='waiting' ORDER BY id ASC LIMIT 1");
if(mysqli_num_rows($next) > 0){
    $row = mysqli_fetch_assoc($next);
    $queue_id = $row['id'];
    $queue_number = $row['queue_number'];
    mysqli_query($conn, "UPDATE queues SET status='called' WHERE id='$queue_id'");
    echo "Now Calling: " . $queue_number;
} else {
    echo "No patients in queue";
}
?>