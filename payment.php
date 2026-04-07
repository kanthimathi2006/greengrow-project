<?php
session_start();
include("db.php");

$plant_id=$_GET['plant_id'];
$price=$_GET['price'];

?>

<h2>Payment Page</h2>

<p>Total Amount : ₹<?php echo $price; ?></p>

<form method="post" action="place_order.php">

<input type="hidden" name="plant_id" value="<?php echo $plant_id; ?>">
<input type="hidden" name="price" value="<?php echo $price; ?>">

<select name="payment_method">

<option>Cash on Delivery</option>
<option>Online Payment</option>

</select>

<br><br>

<button type="submit">Place Order</button>

</form>
