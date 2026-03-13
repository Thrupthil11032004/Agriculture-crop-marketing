<?php 
session_start(); 
include '../config.php'; 
if(!isset($_SESSION['id']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php"); 
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Manage Products</title></head>
<body>
<h2>All Products</h2>
<a href="admin_dashboard.php">Back</a>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Price</th><th>Description</th><th>Farmer</th><th>Action</th></tr>
<?php
$sql="SELECT p.*, u.name as farmer FROM products p JOIN users u ON p.farmer_id=u.id";
$result=$conn->query($sql);
while($row=$result->fetch_assoc()){
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['price']}</td>
    <td>{$row['description']}</td>
    <td>{$row['farmer']}</td>
    <td><a href='delete_product.php?id={$row['id']}'>Delete</a></td>
    </tr>";
}
?>
</table>
</body>
</html>
