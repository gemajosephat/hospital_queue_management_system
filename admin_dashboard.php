<?php
session_start();
include("database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

$total_patients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='patient'"))['total'];
$total_doctors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='doctor'"))['total'];
$today_queues = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM queues"))['total'];

$queue_list = mysqli_query($conn, "SELECT q.queue_number, u.fullname, u.phone, q.status FROM queues q LEFT JOIN users u ON q.user_id = u.id ORDER BY q.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<header class="dashboard-header">
    <div class="logo-section">
        <img src="60423724.jpg" class="logo" onerror="this.src='logo_17178225.png'">
        <h2>Admin Dashboard</h2>
    </div>
    <div class="user-info">
        <span>Administrator</span>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</header>

<section class="dashboard">
    <h1>Hospital Queue Management System</h1>
    <div class="dashboard-cards">
        <div class="card">
            <i class="fa-solid fa-users"></i>
            <h3>Total Patients</h3>
            <h2><?php echo $total_patients; ?></h2>
        </div>
        <div class="card">
            <i class="fa-solid fa-user-doctor"></i>
            <h3>Doctors</h3>
            <h2><?php echo $total_doctors; ?></h2>
        </div>
        <div class="card">
            <i class="fa-solid fa-ticket"></i>
            <h3>Today's Queue</h3>
            <h2><?php echo $today_queues; ?></h2>
        </div>
    </div>
</section>

<section class="table-section" style="padding: 0 40px;">
    <h2>Today's General Queue List</h2>
    <table>
        <thead>
            <tr>
                <th>Queue No</th>
                <th>Patient Name</th>
                <th>Phone</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($queue_list)): ?>
            <tr>
                <td><?php echo $row['queue_number']; ?></td>
                <td><?php echo htmlspecialchars($row['fullname'] ?? 'Walk-In Patient'); ?></td>
                <td><?php echo htmlspecialchars($row['phone'] ?? 'N/A'); ?></td>
                <td><span style="padding: 5px 10px; border-radius: 5px; color: white; background: <?php echo $row['status'] == 'served' ? '#2ecc71' : ($row['status'] == 'called' ? '#3498db' : '#e67e22'); ?>"><?php echo ucfirst($row['status']); ?></span></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</section>
</body>
</html>