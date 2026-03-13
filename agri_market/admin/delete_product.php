<?php 
session_start(); 
include '../config.php'; 
if(!isset($_SESSION['id']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php"); 
    exit();
}
$id=$_GET['id'];
$conn->query("DELETE FROM products WHERE id=$id");
header("Location: manage_products.php");
?>
