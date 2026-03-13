<?php
include 'config.php';
session_start();

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = $_POST['role'];

    $check = $conn->query("SELECT * FROM users WHERE email='$email' AND role='$role'");
    if($check->num_rows > 0){
        $row = $check->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['name'] = $row['name'];

            if($row['role'] == 'admin') header("Location: admin/admin_dashboard.php");
            elseif($row['role'] == 'farmer') header("Location: farmer/farmer_dashboard.php");
            elseif($row['role'] == 'buyer') header("Location: buyer/buyer_dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Email not registered for selected role!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Agri Market</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Montserrat', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: 
        linear-gradient(rgba(46,125,50,0.5), rgba(0,0,0,0.4)),
        url('images/myfarm2.jpg') no-repeat center center fixed;
    background-size: cover;
    position: relative;
    overflow: hidden;
}

/* Glass effect */
.card {
    position: relative;
    z-index: 2;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(8px);
    border-radius: 25px;
    padding: 40px;
    width: 400px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.4);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 60px rgba(0,0,0,0.6);
}

.card h2 {
    font-weight: 700;
    text-align: center;
    margin-bottom: 30px;
    color: #2E7D32;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}

.form-control, .form-select {
    border-radius: 12px;
    padding: 12px;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    box-shadow: 0 0 12px #2E7D32;
    border-color: #2E7D32;
}

.btn-success {
    border-radius: 12px;
    padding: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    background: linear-gradient(90deg, #2E7D32, #66BB6A);
    border: none;
}

.btn-success:hover {
    background: linear-gradient(90deg, #66BB6A, #2E7D32);
}

.alert {
    border-radius: 12px;
}

p {
    font-size: 0.9rem;
    text-align: center;
}

p a {
    color: #2E7D32;
    text-decoration: none;
    font-weight: 600;
}

p a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="card">
    <h2>Sign In</h2>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if(isset($_SESSION['success'])) { 
        echo "<div class='alert alert-success'>".$_SESSION['success']."</div>";
        unset($_SESSION['success']);
    } ?>
    <form method="POST">
        <div class="mb-3">
            <input type="email" name="email" placeholder="Email" class="form-control" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" placeholder="Password" class="form-control" required>
        </div>
        <div class="mb-3">
            <select name="role" class="form-select" required>
                <option value="">Select Role</option>
                <option value="admin">Admin</option>
                <option value="farmer">Farmer</option>
                <option value="buyer">Buyer</option>
            </select>
        </div>
        <button type="submit" name="login" class="btn btn-success w-100">Login</button>
        <p class="mt-3">Don't have an account? <a href="register.php">Register</a></p>
    </form>
</div>
</body>
</html>
