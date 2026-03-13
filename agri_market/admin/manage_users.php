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
<head><title>Manage Users</title></head>
<body>
<h2>All Users</h2>
<a href="admin_dashboard.php">Back</a>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr>
<?php
$result=$conn->query("SELECT * FROM users WHERE role!='admin'");
while($row=$result->fetch_assoc()){
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['role']}</td>
    <td><a href='delete_user.php?id={$row['id']}'>Delete</a></td>
    </tr>";
}
?>
</table>
</body>
</html>
