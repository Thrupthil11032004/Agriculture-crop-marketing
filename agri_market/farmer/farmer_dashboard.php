<?php
session_start(); 
include '../config.php'; // config.php is in parent folder

// Session check
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'farmer'){
    header("Location: ../login.php"); 
    exit();
}

$farmer_id = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Farmer Dashboard</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background: url('../images/myfarm5.jpg') no-repeat center center fixed;
    background-size: cover;
}

/* 🌿 Light Green Card Style */
.container {
    background: rgba(232, 239, 234, 0.92); /* light green transparent background */
    max-width: 950px;
    margin: 50px auto;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(46, 125, 50, 0.25);
    border: 2px solid #a5d6a7;
}

h2 {
    color: #1b5e20;
    text-align: center;
    margin-bottom: 25px;
    font-weight: 700;
}

.btn {
    text-decoration: none;
    color: white;
    background-color: #2e7d32;
    padding: 10px 20px;
    border-radius: 5px;
    margin-right: 10px;
    transition: 0.3s;
    font-weight: 600;
}

.btn:hover {
    background-color: #1b5e20;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 10px;
    overflow: hidden;
}

table, th, td {
    border: 1px solid #c8e6c9;
}

th, td {
    padding: 12px;
    text-align: center;
}

th {
    background-color: #66bb6a;
    color: white;
    font-weight: 600;
}

td {
    background-color: #f1f8e9;
}

.action a {
    background-color: #43a047;
    padding: 6px 12px;
    border-radius: 5px;
    color: white;
    text-decoration: none;
    transition: 0.3s;
    font-weight: 500;
}

.action a:hover {
    background-color: #2e7d32;
}

.no-products {
    text-align: center;
    color: #777;
    font-style: italic;
    padding: 15px;
}
</style>
</head>
<body>

<div class="container">
    <h2>🌾 Welcome, Farmer!</h2>

    <div style="text-align:center; margin-bottom:20px;">
        <a href="add_product.php" class="btn">Add Product</a>
        <a href="../logout.php" class="btn">Logout</a>
    </div>

    <h3 style="color:#2e7d32; text-align:center;">Your Products</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price (₹)</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM products WHERE farmer_id=$farmer_id");

        if($result && $result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $desc = isset($row['description']) ? $row['description'] : 'No description';
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['price']}</td>
                    <td>{$desc}</td>
                    <td class='action'>
                        <a href='edit_product.php?id={$row['id']}'>Edit</a> 
                        <a href='delete_product.php?id={$row['id']}' style='background-color:#e53935;'>Delete</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='no-products'>No products added yet.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
