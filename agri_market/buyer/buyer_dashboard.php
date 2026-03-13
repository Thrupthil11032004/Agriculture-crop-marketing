<?php
session_start();
include '../config.php';

// Only buyer can access
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'buyer'){
    header("Location: ../login.php");
    exit();
}

// Fetch all products with farmer name
$products = $conn->query("SELECT p.*, u.name as farmer_name FROM products p JOIN users u ON p.farmer_id = u.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buyer Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* 🌾 Background and layout */
body {
    background: url('../images/myfarm4.jpg') no-repeat center center fixed; /* Correct relative path */
    background-size: cover;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

/* 🌿 Navbar Styling */
.navbar {
    border-radius: 0 0 20px 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

/* 🌻 Card Styling */
.card {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    background: rgba(255, 255, 255, 0.85); /* Slightly transparent for background */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}

/* 🌸 Buttons */
.btn-success {
    background-color: #2e7d32;
    border: none;
    font-weight: 500;
}

.btn-success:hover {
    background-color: #1b5e20;
}

/* ✨ Text adjustments */
.card-title {
    color: #1b5e20;
    font-weight: 700;
}

.card-text {
    color: #333;
}

.container {
    margin-top: 40px;
}

.overlay {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(3px);
    min-height: 100vh;
    padding-bottom: 60px;
}
</style>
</head>
<body>

<div class="overlay">
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🌾 Agri Market - Buyer</a>
    <div class="d-flex">
        <span class="navbar-text text-white me-3">
            Hello, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋
        </span>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
    <div class="row row-cols-1 row-cols-md-3 g-4">
    <?php while($p = $products->fetch_assoc()){ ?>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h5>
                    <p class="card-text"><strong>Farmer:</strong> <?php echo htmlspecialchars($p['farmer_name']); ?></p>
                    <p class="card-text"><strong>Price:</strong> ₹<?php echo htmlspecialchars($p['price']); ?></p>
                    <p class="card-text"><strong>Quantity:</strong> <?php echo htmlspecialchars($p['quantity']); ?></p>
                    <a href="add_to_cart.php?id=<?php echo $p['id']; ?>" class="btn btn-success w-100">Add to Cart</a>
                </div>
            </div>
        </div>
    <?php } ?>
    </div>
</div>
</div>

</body>
</html>
