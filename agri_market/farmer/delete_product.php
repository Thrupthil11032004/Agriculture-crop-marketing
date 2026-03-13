<?php
session_start();
include '../config.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'farmer'){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$farmer_id = $_SESSION['id'];

$conn->query("DELETE FROM products WHERE id='$id' AND farmer_id='$farmer_id'");
$_SESSION['success'] = "Product deleted successfully!";
header("Location: farmer_dashboard.php");
exit();
?>
