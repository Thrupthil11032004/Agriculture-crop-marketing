<?php
session_start();
include '../config.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'farmer'){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$farmer_id = $_SESSION['id'];

$product = $conn->query("SELECT * FROM products WHERE id='$id' AND farmer_id='$farmer_id'")->fetch_assoc();

if(!$product){
    die("Product not found or access denied!");
}

if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);

    $conn->query("UPDATE products SET name='$name', price='$price', quantity='$quantity' WHERE id='$id' AND farmer_id='$farmer_id'");
    $_SESSION['success'] = "Product updated successfully!";
    header("Location: farmer_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f0f2f5; }
.card { max-width: 500px; margin: 50px auto; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
</style>
</head>
<body>
<div class="card">
    <h3 class="text-center mb-4 text-success">Edit Product</h3>
    <form method="POST">
        <div class="mb-3"><input type="text" name="name" value="<?php echo $product['name']; ?>" class="form-control" required></div>
        <div class="mb-3"><input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" class="form-control" required></div>
        <div class="mb-3"><input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" class="form-control" required></div>
        <button type="submit" name="update" class="btn btn-primary w-100">Update Product</button>
        <a href="farmer_dashboard.php" class="btn btn-secondary w-100 mt-2">Back to Dashboard</a>
    </form>
</div>
</body>
</html>
