<?php
session_start();
include("database.php");

$message = "";
$msg_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = trim($_POST['password']);

    if (empty($fullname) || empty($phone) || empty($password)) {
        $message = "Please fill all fields!";
        $msg_class = "error";
    } else {
        // Verify if mobile phone number is already registered
        $check = mysqli_query($conn, "SELECT id FROM users WHERE phone='$phone'");
        if (mysqli_num_rows($check) > 0) {
            $message = "This phone number is already registered!";
            $msg_class = "error";
        } else {
            // Hash the password for secure registration authentication
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (fullname, phone, password, role, status) VALUES ('$fullname', '$phone', '$hashed_password', 'patient', 'Active')";
            
            if (mysqli_query($conn, $query)) {
                $message = "Registration successful! You can now log in.";
                $msg_class = "success";
            } else {
                $message = "Something went wrong. Please try again.";
                $msg_class = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Hospital Queue System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <img src="60423724.jpg" class="auth-logo" onerror="this.src='logo_17178225.png'">
            <h1>Medical Center</h1>
            <p>Create your account</p>
        </div>

        <h2>Patient Registration</h2>

        <?php if(!empty($message)): ?>
            <div style="padding:10px; margin-bottom:15px; border-radius:5px; text-align:center; background: <?php echo $msg_class == 'success' ? '#e1f5fe; color:#0288d1;' : '#fde8e8; color:#e53935;'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="input-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="fullname" placeholder="Full Name" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-phone"></i>
                <input type="text" name="phone" placeholder="Phone Number" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="regPassword" name="password" placeholder="Password" required>
                <span class="toggle-password" onclick="toggleRegPassword()">
                    <i class="fa-solid fa-eye"></i>
                </span>
            </div>

            <button type="submit" class="btn btn-success" style="width:100%; margin-top:10px;">Register</button>
        </form>
        <p style="margin-top:15px;">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>

<script>
function toggleRegPassword(){
    const pass = document.getElementById("regPassword");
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