<?php
session_start();
include "db.php";

$user=$_SESSION['user'];

$plant=$_POST['plant'];
$price=$_POST['price'];
$qty=$_POST['qty'];
$payment=$_POST['payment'];

$total=$price*$qty;

mysqli_query($conn,"INSERT INTO orders
(username,plant_name,quantity,price,total,payment_method)
VALUES
('$user','$plant','$qty','$price','$total','$payment')");

header("Location:user_orders.php");
?>
