<?php
session_start();
include '../config.php';

// Only admin can access
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// Fetch stats
$total_users = $conn->query("SELECT * FROM users")->num_rows;
$total_farmers = $conn->query("SELECT * FROM users WHERE role='farmer'")->num_rows;
$total_buyers = $conn->query("SELECT * FROM users WHERE role='buyer'")->num_rows;
$total_products = $conn->query("SELECT * FROM products")->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* 🌾 Background */
body {
    background: url('../images/myfarm7.jpg') no-repeat center center fixed; /* Replace with your image */
    background-size: cover;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

/* ✨ Overlay for readability */
.overlay {
    background: rgba(255, 255, 255, 0.9);
    min-height: 100vh;
    padding: 30px;
}

/* 🌿 Navbar styling */
.navbar {
    border-radius: 0 0 20px 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

/* 🌸 Cards */
.card {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.25);
}

.card h3 {
    font-weight: 700;
}

.table {
    background: rgba(36, 30, 30, 0.95); /* Transparent table background */
    border-radius: 10px;
}

h4 {
    color: #6da670ff;
    margin-bottom: 20px;
}
</style>
</head>
<body>
<div class="overlay">
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🌾 Agri Market - Admin</a>
    <div class="d-flex">
        <span class="navbar-text text-white me-3">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card p-4 text-center bg-primary text-white">
                Total Users <h3><?php echo $total_users; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 text-center bg-success text-white">
                Total Farmers <h3><?php echo $total_farmers; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 text-center bg-warning text-dark">
                Total Buyers <h3><?php echo $total_buyers; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 text-center bg-info text-white">
                Total Products <h3><?php echo $total_products; ?></h3>
            </div>
        </div>
    </div>

    <div class="card p-3 mt-4">
        <h4>Manage Users</h4>
        <table class="table table-striped mt-3">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php
            $users = $conn->query("SELECT * FROM users");
            while($u = $users->fetch_assoc()){
                echo "<tr>
                    <td>{$u['id']}</td>
                    <td>{$u['name']}</td>
                    <td>{$u['email']}</td>
                    <td>{$u['role']}</td>
                    <td><a href='manage_users.php?delete={$u['id']}' class='btn btn-danger btn-sm'>Delete</a></td>
                </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
</div>
</body>
</html>
