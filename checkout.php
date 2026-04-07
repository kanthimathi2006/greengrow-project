<?php
session_start();
include "db.php";

$plant=$_GET['plant_name'];
$price=$_GET['price'];
$plant_id=$_GET['plant_id'];
?>

<!DOCTYPE html>
<html>

<head>

<title>Checkout</title>

<style>

body{
font-family:Segoe UI;
background:#f1f8e9;
}

.box{
width:400px;
margin:auto;
background:white;
padding:20px;
border-radius:10px;
}

input,select{
width:100%;
padding:10px;
margin:10px 0;
}

button{
background:#2e7d32;
color:white;
padding:10px;
border:none;
width:100%;
}

</style>

</head>

<body>

<div class="box">

<h2>Checkout</h2>

<form method="POST" action="place_order.php">

<input type="hidden" name="plant" value="<?php echo $plant; ?>">
<input type="hidden" name="price" value="<?php echo $price; ?>">
<input type="hidden" name="plant_id" value="<?php echo $plant_id; ?>">

Plant Name
<input type="text" value="<?php echo $plant; ?>" readonly>

Price
<input type="text" value="₹<?php echo $price; ?>" readonly>

Quantity
<input type="number" name="qty" value="1" required>

Payment

<select name="payment">

<option value="Cash on Delivery">Cash on Delivery</option>

<option value="Paid Online">Online Payment</option>

</select>

<button name="order">Place Order</button>

</form>

</div>

</body>
</html>
