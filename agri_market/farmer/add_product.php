<?php
session_start();
include '../config.php';

// Only farmer can access
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'farmer'){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['add'])){
    // Get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $farmer_id = $_SESSION['id'];

    // Prepare statement
    $stmt = $conn->prepare("INSERT INTO products (name, price, quantity, farmer_id) VALUES (?, ?, ?, ?)");
    if($stmt === false){
        $err = $conn->error;
        if(stripos($err, 'Unknown column') !== false && stripos($err, 'quantity') !== false){
            $alter = $conn->query("ALTER TABLE products ADD COLUMN quantity INT NOT NULL DEFAULT 0 AFTER price");
            if($alter){
                $stmt = $conn->prepare("INSERT INTO products (name, price, quantity, farmer_id) VALUES (?, ?, ?, ?)");
                if($stmt === false){
                    die("Prepare failed after adding column: " . $conn->error);
                }
            } else {
                die("Failed to add 'quantity' column: " . $conn->error);
            }
        } else {
            die("Prepare failed: " . $conn->error);
        }
    }

    $stmt->bind_param("sdii", $name, $price, $quantity, $farmer_id); 
    if($stmt->execute()){
        $_SESSION['success'] = "Product added successfully!";
        header("Location: farmer_dashboard.php");
        exit();
    } else {
        $error = "Failed to add product! Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product - Agri Market</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<style>
/* 🌾 Full-page background */
body {
    margin: 0;
    font-family: 'Montserrat', sans-serif;
    height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)),
                url('../images/myfarm7.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* 🌿 Card styling */
.card {
    background: rgba(255,255,255,0.95);
    border-radius: 20px;
    padding: 40px;
    width: 400px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.6);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.7);
}

/* 🌸 Card title */
.card h3 {
    font-weight: 600;
    text-align: center;
    margin-bottom: 30px;
    color: #28a745;
}

/* Form styling */
.form-control {
    border-radius: 10px;
    padding: 12px;
    transition: all 0.3s ease;
}
.form-control:focus {
    box-shadow: 0 0 10px #28a745;
    border-color: #28a745;
}

/* Buttons */
.btn-success {
    border-radius: 10px;
    padding: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-success:hover {
    background: #218838;
}
.btn-secondary {
    border-radius: 10px;
    padding: 12px;
    font-weight: 600;
}

/* Alerts */
.alert {
    border-radius: 10px;
    text-align: center;
}
</style>
</head>
<body>
<div class="card">
    <h3>Add New Product</h3>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if(isset($_SESSION['success'])) { 
        echo "<div class='alert alert-success'>".$_SESSION['success']."</div>";
        unset($_SESSION['success']);
    } ?>
    <form method="POST">
        <div class="mb-3">
            <input type="text" name="name" placeholder="Product Name" class="form-control" required>
        </div>
        <div class="mb-3">
            <input type="number" step="0.01" name="price" placeholder="Price" class="form-control" required>
        </div>
        <div class="mb-3">
            <input type="number" name="quantity" placeholder="Quantity" class="form-control" required>
        </div>
        <button type="submit" name="add" class="btn btn-success w-100">Add Product</button>
        <a href="farmer_dashboard.php" class="btn btn-secondary w-100 mt-2">Back to Dashboard</a>
    </form>
</div>
</body>
</html>
