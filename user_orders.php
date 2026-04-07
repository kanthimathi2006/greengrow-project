<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

/* CANCEL ORDER */
if(isset($_GET['cancel'])){
    $id = $_GET['cancel'];
    mysqli_query($conn,"UPDATE orders SET status='Cancelled' WHERE id='$id' AND username='$user'");
    header("Location:user_orders.php");
    exit;
}

/* RETURN ORDER */
if(isset($_GET['return'])){
    $id = $_GET['return'];
    mysqli_query($conn,"UPDATE orders SET return_status='Returned' WHERE id='$id' AND username='$user'");
    header("Location:user_orders.php");
    exit;
}

/* FETCH ORDERS */
$orders = mysqli_query($conn,"SELECT * FROM orders WHERE username='$user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders - GreenGrow</title>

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
width:90%;
margin:40px auto;
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
padding:30px;
border-radius:15px;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 10px 30px rgba(0,0,0,0.5);
overflow-x:auto;
}

/* TITLE */
h2{
text-align:center;
color:#a5ffb2;
margin-bottom:25px;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
min-width:900px;
}

th, td{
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

/* STATUS */
.status-booked{
color:#00e676;
font-weight:bold;
}

.status-cancelled{
color:#ff5252;
font-weight:bold;
}

.status-returned{
color:#ffca28;
font-weight:bold;
}

/* BUTTONS */
.cancel-btn{
background:#e53935;
color:white;
padding:6px 12px;
border-radius:6px;
text-decoration:none;
display:inline-block;
transition:0.3s;
}

.cancel-btn:hover{
background:#ff5252;
}

.return-btn{
background:#fb8c00;
color:white;
padding:6px 12px;
border-radius:6px;
text-decoration:none;
display:inline-block;
transition:0.3s;
}

.return-btn:hover{
background:#ffb74d;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
<div>🌱 GreenGrow</div>
<div class="nav-links">
<a href="dashboard.php">🏠 Dashboard</a>
<a href="shopping.php">🛒 Shop</a>
<a href="cart.php">🧺 Cart</a>
</div>
</div>

<!-- CONTAINER -->
<div class="container">

<h2>My Orders</h2>

<table>

<tr>
<th>ID</th>
<th>Plant</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
<th>Return</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($orders)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= !empty($row['plant_name']) ? $row['plant_name'] : "N/A"; ?></td>

<td><?= ($row['quantity'] > 0) ? $row['quantity'] : 1; ?></td>

<!-- ✅ FIXED PRICE -->
<td>
₹<?= ($row['price'] > 0) ? $row['price'] : 0; ?>
</td>

<!-- TOTAL -->
<td>₹<?= $row['total']; ?></td>

<!-- PAYMENT -->
<td>
<?= ($row['payment_method']=="Cash on Delivery") ? "Cash on Delivery" : "Paid Online"; ?>
</td>

<!-- STATUS -->
<td>
<?php
if($row['status']=="Booked"){
    echo "<span class='status-booked'>Booked</span>";
}else{
    echo "<span class='status-cancelled'>Cancelled</span>";
}
?>
</td>

<!-- RETURN -->
<td>
<?= ($row['return_status']=="Returned") 
? "<span class='status-returned'>Returned</span>" 
: "Not Returned"; ?>
</td>

<td><?= $row['order_date']; ?></td>

<!-- ACTION -->
<td>

<?php if($row['status']=="Booked"){ ?>

<a class="cancel-btn" href="?cancel=<?= $row['id']; ?>">Cancel</a>

<br><br>

<?php if($row['return_status']=="Not Returned"){ ?>
<a class="return-btn" href="?return=<?= $row['id']; ?>">Return</a>
<?php } ?>

<?php } else { echo "Cancelled"; } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
