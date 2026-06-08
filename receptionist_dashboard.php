<?php
session_start();
include("database.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist'){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $fullname = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $check = mysqli_query($conn, "SELECT id FROM users WHERE phone='$phone'");
    if(mysqli_num_rows($check) > 0){
        $user_id = mysqli_fetch_assoc($check)['id'];
    } else {
        $dummy_pass = password_hash("123456", PASSWORD_DEFAULT);
        mysqli_query($conn, "INSERT INTO users (fullname, phone, password, role, status) VALUES ('$fullname', '$phone', '$dummy_pass', 'patient', 'Active')");
        $user_id = mysqli_insert_id($conn);
    }
    
    $setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM system_settings LIMIT 1"));
    $newNumber = $setting['current_number'] + 1;
    $queueNumber = $setting['queue_prefix'] . str_pad($newNumber, 3, "0", STR_PAD_LEFT);
    
    mysqli_query($conn, "UPDATE system_settings SET current_number='$newNumber' WHERE id=1");
    mysqli_query($conn, "INSERT INTO queues (user_id, queue_number, status) VALUES ('$user_id', '$queueNumber', 'waiting')");
}

$today_patients = mysqli_query($conn, "SELECT q.queue_number, u.fullname, u.phone, q.status FROM queues q JOIN users u ON q.user_id=u.id ORDER BY q.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<header class="dashboard-header">
    <div class="logo-section">
        <img src="60423724.jpg" class="logo" onerror="this.src='logo_17178225.png'">
        <h2>Reception Dashboard</h2>
    </div>
    <div class="user-info">
        <span>Receptionist Desk</span>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</header>

<section class="register-patient">
    <h2>Register Walk-In Patient</h2>
    <form action="receptionist_dashboard.php" method="POST">
        <div class="form-row">
            <input type="text" name="name" placeholder="Patient Full Name" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <select required>
                <option value="">Select Department</option>
                <option>General Clinic</option>
                <option>Dental</option>
                <option>Laboratory</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Generate Queue Number</button>
    </form>
</section>

<section class="patient-list">
    <h2>Today's Registered Patients</h2>
    <table>
        <thead>
            <tr>
                <th>Queue</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($today_patients)): ?>
            <tr>
                <td><?php echo $row['queue_number']; ?></td>
                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo ucfirst($row['status']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</section>
</body>
</html>