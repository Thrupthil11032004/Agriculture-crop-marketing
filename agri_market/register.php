<?php
include 'config.php';
session_start();

// ===== registration handling =====
if(isset($_POST['register'])){
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = $_POST['role'];

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($check->num_rows > 0){
        $error = "Email already registered!";
    } else {
        $pass_hashed = password_hash($password, PASSWORD_BCRYPT);
        $insert = $conn->query("INSERT INTO users (name, email, password, role) VALUES ('$name','$email','$pass_hashed','$role')");
        if($insert){
            $_SESSION['success'] = "Registration successful! Please login.";
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed!";
        }
    }
}

// ===== background image debug helper =====
$image_rel_path = 'images/myfarm3.jpg';                // relative path used in CSS
$image_file = __DIR__ . '/' . $image_rel_path;         // server file path
$bg_warning = '';
if (!file_exists($image_file)) {
    $bg_warning = "Background image not found at <strong>$image_file</strong>. 
                   Put your image at <code>/agri_market/images/myfarm3.jpg</code> and ensure the file name / extension match exactly (case-sensitive on some systems).";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Agri Market</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<style>
/* Page background with soft green overlay + relative image path from PHP variable */
body {
    margin: 0;
    font-family: 'Montserrat', sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background:
      linear-gradient(rgba(46,125,50,0.45), rgba(0,0,0,0.28)),
      url('<?php echo $image_rel_path; ?>') no-repeat center center fixed;
    background-size: cover;
    position: relative;
    overflow: hidden;
}

/* Glass card */
.card {
    position: relative;
    z-index: 2;
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(8px);
    border-radius: 18px;
    padding: 34px;
    width: 400px;
    box-shadow: 0 18px 40px rgba(0,0,0,0.35);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 26px 60px rgba(0,0,0,0.45);
}

.card h2 {
    font-weight: 700;
    text-align: center;
    margin-bottom: 22px;
    color: #2E7D32;
    text-shadow: 0 1px 2px rgba(0,0,0,0.15);
}

/* Form controls */
.form-control, .form-select {
    border-radius: 10px;
    padding: 11px;
    transition: all 0.25s ease;
}
.form-control:focus, .form-select:focus {
    box-shadow: 0 0 10px rgba(46,125,50,0.25);
    border-color: #2E7D32;
}

/* Buttons and alerts */
.btn-success {
    border-radius: 10px;
    padding: 11px;
    font-weight: 600;
    background: linear-gradient(90deg, #2E7D32, #66BB6A);
    border: none;
}
.btn-success:hover {
    background: linear-gradient(90deg, #66BB6A, #2E7D32);
}
.alert {
    border-radius: 10px;
    margin-bottom: 12px;
    font-size: 0.95rem;
}

/* Small helpers */
.particle {
    position: absolute;
    width: 7px;
    height: 7px;
    background: rgba(255,255,255,0.6);
    border-radius: 50%;
    animation: floatParticle linear infinite;
}
@keyframes floatParticle {
    0% { transform: translateY(100vh) scale(0.5); opacity: 0; }
    50% { opacity: 1; }
    100% { transform: translateY(-50vh) scale(1); opacity:0; }
}
p { font-size: 0.9rem; margin:0; }
p a { color:#2E7D32; text-decoration:none; font-weight:600; }
p a:hover { text-decoration:underline; }
</style>
</head>
<body>

<!-- optional floating particles -->
<div class="particle" style="left:8%; animation-duration:12s;"></div>
<div class="particle" style="left:28%; animation-duration:14s;"></div>
<div class="particle" style="left:48%; animation-duration:16s;"></div>
<div class="particle" style="left:68%; animation-duration:13s;"></div>
<div class="particle" style="left:88%; animation-duration:15s;"></div>

<div class="card">
    <h2>Register</h2>

    <!-- show image warning if missing (helpful for debugging) -->
    <?php if($bg_warning): ?>
        <div class="alert alert-warning"><?php echo $bg_warning; ?></div>
    <?php endif; ?>

    <!-- show other messages -->
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if(isset($_SESSION['success'])) {
        echo "<div class='alert alert-success'>".$_SESSION['success']."</div>";
        unset($_SESSION['success']);
    } ?>

    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <input type="text" name="name" placeholder="Full Name" class="form-control" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" placeholder="Email" class="form-control" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" placeholder="Password" class="form-control" required>
        </div>
        <div class="mb-3">
            <select name="role" class="form-select" required>
                <option value="">Select Role</option>
                <option value="farmer">Farmer</option>
                <option value="buyer">Buyer</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit" name="register" class="btn btn-success w-100">Register</button>
        <p class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></p>
    </form>
</div>

</body>
</html>
