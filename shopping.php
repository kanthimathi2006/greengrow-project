<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$today = date("Y-m-d");

/* ADD TO CART */
if(isset($_POST['add'])){
    $plant_id = $_POST['plant_id'];
    $qty = $_POST['qty'];

    $res = mysqli_query($conn,"
    SELECT *,
    CASE 
    WHEN offer_price IS NOT NULL 
    AND offer_start <= '$today' 
    AND offer_end >= '$today'
    THEN offer_price
    ELSE price
    END AS final_price
    FROM plants WHERE id='$plant_id'
    ");

    $row = mysqli_fetch_assoc($res);
    $stock = $row['stock'];

    if($qty <= $stock){

        mysqli_query($conn,"UPDATE plants SET stock = stock - $qty WHERE id='$plant_id'");

        $check = mysqli_query($conn,"SELECT * FROM cart WHERE plant_id='$plant_id' AND username='$user'");
        if(mysqli_num_rows($check)>0){
            mysqli_query($conn,"UPDATE cart SET quantity=quantity+$qty WHERE plant_id='$plant_id' AND username='$user'");
        } else {
            mysqli_query($conn,"INSERT INTO cart(username,plant_id,quantity) VALUES('$user','$plant_id','$qty')");
        }

        echo "<script>alert('Added to cart'); window.location='shopping.php';</script>";

    } else {
        echo "<script>alert('Not enough stock');</script>";
    }
}

/* ORDER NOW */
if(isset($_GET['plant_id'])){
    $plant_id = $_GET['plant_id'];

    $res = mysqli_query($conn,"
    SELECT *,
    CASE 
    WHEN offer_price IS NOT NULL 
    AND offer_start <= '$today' 
    AND offer_end >= '$today'
    THEN offer_price
    ELSE price
    END AS final_price
    FROM plants WHERE id='$plant_id'
    ");

    $row = mysqli_fetch_assoc($res);

    if($row['stock'] > 0){

        mysqli_query($conn,"UPDATE plants SET stock = stock - 1 WHERE id='$plant_id'");
        mysqli_query($conn,"INSERT INTO cart(username,plant_id,quantity) VALUES('$user','$plant_id',1)");

        echo "<script>alert('Order placed'); window.location='cart.php';</script>";

    } else {
        echo "<script>alert('Out of stock');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>GreenGrow Shopping</title>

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

/* HEADER */
.header{
background:rgba(0,0,0,0.4);
backdrop-filter:blur(10px);
color:#a5ffb2;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
border-bottom:1px solid rgba(255,255,255,0.1);
}

.logo{
font-size:22px;
font-weight:bold;
}

/* NAVBAR */
.navbar{
background:rgba(0,0,0,0.5);
padding:10px 40px;
display:flex;
justify-content:flex-end;
}

.navbar a{
color:#c8e6c9;
text-decoration:none;
margin-left:25px;
transition:0.3s;
}

.navbar a:hover{
color:#a5ffb2;
}

/* PRODUCTS GRID */
.products{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
gap:25px;
padding:40px;
}

/* CARD */
.card{
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
padding:20px;
border-radius:15px;
text-align:center;
border:1px solid rgba(255,255,255,0.1);
transition:0.4s;
position:relative;
}

/* HOVER */
.card:hover{
transform:translateY(-8px) scale(1.03);
background:rgba(76,175,80,0.15);
box-shadow:0 10px 30px rgba(0,0,0,0.6);
}

/* IMAGE */
.card img{
width:140px;
height:140px;
object-fit:cover;
border-radius:10px;
margin-bottom:10px;
}

/* PRICE */
.price{
font-size:18px;
font-weight:bold;
color:#a5ffb2;
}

.old{
text-decoration:line-through;
color:#aaa;
font-size:14px;
}

.offer{
color:#00e676;
font-size:18px;
font-weight:bold;
}

/* OFFER BADGE */
.badge{
background:#00c853;
color:white;
padding:4px 10px;
border-radius:20px;
font-size:12px;
display:inline-block;
margin-top:5px;
}

/* BUTTON */
.btn{
background:#2e7d32;
color:white;
padding:10px;
border:none;
border-radius:6px;
width:100%;
margin-top:8px;
cursor:pointer;
transition:0.3s;
}

.btn:hover{
background:#66bb6a;
}

/* ORDER BUTTON */
.order-btn{
background:#ff9800;
}

.order-btn:hover{
background:#fb8c00;
}

/* QTY */
.qty{
width:60px;
padding:5px;
margin-top:10px;
background:#1b5e20;
color:white;
border:none;
border-radius:5px;
text-align:center;
}

</style>

</head>

<body>

<!-- HEADER -->
<div class="header">
<div class="logo">🌱 GreenGrow Nursery</div>
<a href="dashboard.php" style="color:#a5ffb2;">⬅ Back</a>
</div>

<!-- NAVBAR -->
<div class="navbar">
<a href="cart.php">🛒 Cart</a>
<a href="user_orders.php">📦 Orders</a>
<a href="logout.php">🚪 Logout</a>
</div>

<!-- PRODUCTS -->
<div class="products">

<?php
$result = mysqli_query($conn,"
SELECT *,
CASE 
WHEN offer_price IS NOT NULL 
AND offer_start <= '$today' 
AND offer_end >= '$today'
THEN offer_price
ELSE price
END AS final_price
FROM plants
");

while($row=mysqli_fetch_assoc($result)){
?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p><?php echo $row['category']; ?></p>

<!-- PRICE -->
<?php if($row['offer_price'] && $row['offer_start'] <= $today && $row['offer_end'] >= $today){ ?>

<p class="offer">🔥 ₹<?php echo $row['offer_price']; ?></p>
<p class="old">₹<?php echo $row['price']; ?></p>
<span class="badge"><?php echo $row['offer_name']; ?></span>

<?php } else { ?>

<p class="price">₹<?php echo $row['price']; ?></p>

<?php } ?>

<p>Stock: <?php echo $row['stock']; ?></p>

<?php if($row['stock']>0){ ?>

<form method="POST">
<input type="hidden" name="plant_id" value="<?php echo $row['id']; ?>">
<input type="number" name="qty" value="1" min="1" max="<?php echo $row['stock']; ?>" class="qty">
<button class="btn" name="add">Add to Cart</button>
</form>

<a href="shopping.php?plant_id=<?php echo $row['id']; ?>">
<button class="btn order-btn">Order Now</button>
</a>

<?php } else { ?>

<p style="color:red;">Out of Stock</p>

<?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>
