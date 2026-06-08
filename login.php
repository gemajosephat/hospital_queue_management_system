<?php
session_start();
include("database.php");

$error_message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE phone='$phone'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            // Role-based navigation mapping links
            if($user['role'] == "admin"){
                header("Location: admin_dashboard.php");
            }elseif($user['role'] == "doctor"){
                header("Location: doctor_dashboard.php");
            }elseif($user['role'] == "receptionist"){
                header("Location: receptionist_dashboard.php");
            }else{
                header("Location: patient_dashboard.php");
            }
            exit();
        }
    }
    $error_message = "Invalid Phone Number or Password!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hospital Queue System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <img src="60423724.jpg" class="auth-logo" onerror="this.src='logo_17178225.png'">
            <h1>Medical Center</h1>
            <p>Login to continue</p>
        </div>

        <h2>User Login</h2>

        <?php if(!empty($error_message)): ?>
            <div style="color: red; background: #fde8e8; padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center;">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="input-group">
                <i class="fa-solid fa-phone"></i>
                <input type="text" name="phone" placeholder="Phone Number" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePassword()">
                    <i class="fa-solid fa-eye"></i>
                </span>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">Login</button>
        </form>
        <p style="margin-top:15px;">Don't have an account? <a href="register.php">Register</a></p>
    </div>
</div>

<script>
function togglePassword(){
    const pass = document.getElementById("password");
    const icon = document.querySelector(".toggle-password i");
    if(pass.type === "password"){
        pass.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    }else{
        pass.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>
</body>
</html>