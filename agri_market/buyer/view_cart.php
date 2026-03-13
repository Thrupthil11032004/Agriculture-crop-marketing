<?php
session_start();
include '../config.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'buyer'){
    header("Location: ../login.php");
    exit();
}

$buyer_id = $_SESSION['id'];
$cart_items = $conn->query("SELECT c.id as cart_id, p.name, p.price, c.quantity 
                            FROM cart c 
                            JOIN products p ON c.product_id=p.id 
                            WHERE c.buyer_id='$buyer_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* 🌾 Background */
body {
    background: url('../images/myfarm6.jpg') no-repeat center center fixed; /* Replace with your image path */
    background-size: cover;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

/* ✨ Overlay for better readability */
.overlay {
    background: rgba(255, 255, 255, 0.9);
    min-height: 100vh;
    padding: 50px 20px;
}

/* Table styling */
table {
    background: rgba(178, 222, 112, 0.69);
    border-radius: 10px;
}

h3, h4 {
    color: #2e7d32;
    font-weight: 600;
    text-align: center;
    margin-bottom: 20px;
}

.btn-secondary {
    background-color: #388e3c;
    border: none;
}

.btn-secondary:hover {
    background-color: #2e7d32;
}
</style>
</head>
<body>
<div class="overlay container">
    <h3>Your Cart</h3>
    <table class="table table-striped mt-3 text-center">
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $grand_total=0; while($item=$cart_items->fetch_assoc()): 
            $total = $item['price'] * $item['quantity'];
            $grand_total += $total;
        ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>₹<?php echo htmlspecialchars($item['price']); ?></td>
                <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                <td>₹<?php echo htmlspecialchars($total); ?></td>
                <td>
                    <a href="checkout.php?cart_id=<?php echo $item['cart_id']; ?>" class="btn btn-success btn-sm">Buy</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <h4>Grand Total: ₹<?php echo $grand_total; ?></h4>
    <div class="text-center mt-3">
        <a href="buyer_dashboard.php" class="btn btn-secondary">Back to Products</a>
    </div>
</div>
</body>
</html>
