<?php
session_start();
include '../config.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'buyer'){
    header("Location: ../login.php");
    exit();
}

$buyer_id = $_SESSION['id'];
$product_id = $_GET['id'];

// Check if already in cart
$check = $conn->query("SELECT * FROM cart WHERE buyer_id='$buyer_id' AND product_id='$product_id'");
if($check->num_rows == 0){
    $conn->query("INSERT INTO cart (buyer_id, product_id, quantity) VALUES ('$buyer_id','$product_id',1)");
}

header("Location: view_cart.php");
exit();
?>
