<?php
session_start();
include '../config.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'buyer'){
    header("Location: ../login.php");
    exit();
}

$cart_id = $_GET['cart_id'];
$buyer_id = $_SESSION['id'];

// Simple checkout simulation: remove item from cart
$conn->query("DELETE FROM cart WHERE id='$cart_id' AND buyer_id='$buyer_id'");
$_SESSION['success'] = "Order placed successfully!";
header("Location: view_cart.php");
exit();
?>
