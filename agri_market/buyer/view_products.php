<?php 
session_start(); 
include '../config.php'; 

if(!isset($_SESSION['id']) || $_SESSION['role']!='buyer'){
    header("Location: ../login.php"); 
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Available Products</title></head>
<body>
<h2>Products</h2>
<a href="buyer_dashboard.php">Back</a>
<table border="1">
<tr><th>Name</th><th>Price</th><th>Description</th><th>Action</th></tr>
<?php
$result=$conn->query("SELECT * FROM products");
while($row=$result->fetch_assoc()){
    echo "<tr>
    <td>{$row['name']}</td>
    <td>{$row['price']}</td>
    <td>{$row['description']}</td>
    <td><a href='add_to_cart.php?id={$row['id']}'>Add to Cart</a></td>
    </tr>";
}
?>
</table>
</body>
</html>
