<?php
session_start();
include("database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor'){
    header("Location: login.php");
    exit();
}

$waiting_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM queues WHERE status='waiting'"))['total'];
$called_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM queues WHERE status='called'"))['total'];

$patients = mysqli_query($conn, "SELECT q.id, q.queue_number, u.fullname, u.phone, q.status FROM queues q JOIN users u ON q.user_id=u.id WHERE q.status != 'served' ORDER BY q.id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<header class="dashboard-header">
    <div class="logo-section">
        <img src="60423724.jpg" class="logo" onerror="this.src='logo_17178225.png'">
        <h2>Doctor Dashboard</h2>
    </div>
    <div class="user-info">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</header>

<section class="doctor-dashboard" style="padding: 40px;">
    <h1>Patient Queue Management</h1>
    <div class="doctor-stats" style="display:flex; gap:20px; margin-bottom:30px;">
        <div class="stat-card" style="background:white; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05); flex:1;">
            <h3>Waiting Patients</h3>
            <h2><?php echo $waiting_count; ?></h2>
        </div>
        <div class="stat-card" style="background:white; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05); flex:1;">
            <h3>Active Called Patients</h3>
            <h2><?php echo $called_count; ?></h2>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Queue No</th>
                <th>Patient Name</th>
                <th>Phone</th>
                <th>Current Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($patients)): ?>
            <tr>
                <td><?php echo $row['queue_number']; ?></td>
                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><span style="text-transform:capitalize; font-weight:bold; color:<?php echo $row['status']=='called'?'#2980b9':'#e67e22';?>"><?php echo $row['status']; ?></span></td>
                <td>
                    <?php if($row['status'] == 'waiting'): ?>
                        <a href="doctor_call_next.php?action=call&id=<?php echo $row['id']; ?>" class="btn btn-primary" style="text-decoration:none; display:inline-block;">Call Patient</a>
                    <?php else: ?>
                        <a href="doctor_call_next.php?action=serve&id=<?php echo $row['id']; ?>" class="btn btn-success" style="text-decoration:none; display:inline-block;">Mark Served</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</section>
</body>
</html>