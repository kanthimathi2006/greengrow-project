<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$today = date("Y-m-d");

/* FETCH CART ITEMS */
$result = mysqli_query($conn,"
SELECT plants.name, plants.price AS original_price,
cart.price, cart.quantity,
plants.offer_price, plants.offer_start, plants.offer_end
FROM cart
JOIN plants ON cart.plant_id = plants.id
WHERE cart.username='$user'
");

$total = 0;

/* PLACE ORDER */
if(isset($_POST['place_order'])){

$payment = $_POST['payment'];

$result2 = mysqli_query($conn,"
SELECT plants.name, plants.price AS original_price,
cart.price, cart.quantity
FROM cart
JOIN plants ON cart.plant_id = plants.id
WHERE cart.username='$user'
");

while($row=mysqli_fetch_assoc($result2)){

$plant = $row['name'];

/* FINAL PRICE */
$price = $row['price'];

if($price == 0 || $price == NULL){
    $price = $row['original_price'];
}

$qty = $row['quantity'];
$sub = $price * $qty;

/* INSERT ORDER */
mysqli_query($conn,"INSERT INTO orders
(username,plant_name,quantity,price,total,payment_method)
VALUES
('$user','$plant','$qty','$price','$sub','$payment')");
}

/* CLEAR CART */
mysqli_query($conn,"DELETE FROM cart WHERE username='$user'");

echo "<script>alert('Order Placed Successfully'); window.location='user_orders.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout - GreenGrow</title>

<style>

/* RESET */
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI', sans-serif;
}

/* BODY */
body{
background:linear-gradient(135deg,#0f2f1f,#1b5e20,#2e7d32);
color:#e8f5e9;
}

/* NAVBAR */
.navbar{
background:rgba(0,0,0,0.5);
backdrop-filter:blur(10px);
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
border-bottom:1px solid rgba(255,255,255,0.1);
}

.nav-links a{
color:#c8e6c9;
text-decoration:none;
margin-left:20px;
transition:0.3s;
}

.nav-links a:hover{
color:#a5ffb2;
}

/* CONTAINER */
.container{
width:85%;
margin:40px auto;
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
padding:30px;
border-radius:15px;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

/* TITLE */
h2{
text-align:center;
color:#a5ffb2;
margin-bottom:20px;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
text-align:center;
}

th{
background:rgba(76,175,80,0.4);
color:#fff;
}

tr{
border-bottom:1px solid rgba(255,255,255,0.1);
}

/* PRICE */
.old{
text-decoration:line-through;
color:#aaa;
font-size:13px;
}

.offer{
color:#00e676;
font-weight:bold;
}

/* TOTAL */
.total{
font-size:18px;
font-weight:bold;
color:#a5ffb2;
}

/* BUTTON */
button{
background:#2e7d32;
color:white;
padding:12px 25px;
border:none;
border-radius:8px;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#66bb6a;
}

/* RADIO */
input[type="radio"]{
accent-color:#00e676;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
<div>🌱 GreenGrow</div>
<div class="nav-links">
<a href="shopping.php">🛒 Shop</a>
<a href="cart.php">🧺 Cart</a>
<a href="user_orders.php">📦 Orders</a>
</div>
</div>

<!-- CONTAINER -->
<div class="container">

<h2>Checkout</h2>

<table>

<tr>
<th>Plant</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ 

$price = $row['price'];

if($price == 0 || $price == NULL){
    if($row['offer_price'] && $row['offer_start'] <= $today && $row['offer_end'] >= $today){
        $price = $row['offer_price'];
    } else {
        $price = $row['original_price'];
    }
}

$sub = $price * $row['quantity'];
$total += $sub;
?>

<tr>
<td><?php echo $row['name']; ?></td>

<td>
₹<?php echo $price; ?>

<?php if($row['offer_price'] && $row['offer_start'] <= $today && $row['offer_end'] >= $today){ ?>
<br>
<span class="old">₹<?php echo $row['original_price']; ?></span>
<span class="offer">🔥 Offer</span>
<?php } ?>
</td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $sub; ?></td>
</tr>

<?php } ?>

<tr class="total">
<td colspan="3">Grand Total</td>
<td>₹<?php echo $total; ?></td>
</tr>

</table>

<br>

<form method="POST">

<h3>Select Payment</h3>

<br>

<input type="radio" name="payment" value="Cash on Delivery" required> Cash on Delivery  
<br><br>
<input type="radio" name="payment" value="Online Payment"> Online Payment  

<br><br>

<button name="place_order">Place Order</button>

</form>

</div>

</body>
</html>
