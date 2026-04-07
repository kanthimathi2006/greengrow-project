<?php
session_start();
include("db.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['user'];

// Add to cart
if(isset($_GET['add'])){
    $plant_id = intval($_GET['add']);

    // Get plant price
    $res = mysqli_query($conn,"SELECT price, offer_price FROM plants WHERE id='$plant_id'");
    $plant = mysqli_fetch_assoc($res);
    $price = $plant['offer_price'] > 0 ? $plant['offer_price'] : $plant['price'];

    // Check if already in cart
    $check = mysqli_query($conn,"SELECT * FROM cart WHERE username='$username' AND plant_id='$plant_id'");
    if(mysqli_num_rows($check) > 0){
        // Increase quantity
        mysqli_query($conn,"UPDATE cart SET quantity = quantity + 1 WHERE username='$username' AND plant_id='$plant_id'");
    }else{
        mysqli_query($conn,"INSERT INTO cart(username, plant_id, quantity, price) VALUES('$username','$plant_id',1,'$price')");
    }

    // Redirect to cart page
    header("Location: cart.php");
    exit;
}

// Fetch special offers
$date = date("Y-m-d H:i:s");
$query = "SELECT * FROM plants 
WHERE offer_price IS NOT NULL 
AND offer_end > '$date'";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Special Offers - GreenGrow</title>

<style>
/* RESET */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}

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
color:#ffb74d; /* hover orange */
}

/* TITLE */
.title{
font-size:22px;
font-weight:bold;
color:#ffb74d;
}

/* CONTAINER */
.container{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
padding:40px;
}

/* CARD */
.card{
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
border-radius:15px;
padding:15px;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 10px 30px rgba(0,0,0,0.5);
text-align:center;
position:relative;
transition:0.3s;
}

.card:hover{
transform:translateY(-10px) scale(1.03);
}

/* BADGE */
.badge{
position:absolute;
top:10px;
left:10px;
background:linear-gradient(45deg,#ff1744,#ff9100);
color:white;
padding:6px 10px;
font-size:12px;
border-radius:6px;
font-weight:bold;
}

/* IMAGE */
.card img{
width:100%;
height:180px;
object-fit:cover;
border-radius:10px;
}

/* NAME */
.card h3{
color:#a5ffb2;
margin:10px 0;
}

/* PRICE */
.price{
text-decoration:line-through;
color:#bbb;
}

/* OFFER PRICE */
.offer{
color:#ffb74d;
font-size:20px;
font-weight:bold;
}

/* TIMER */
.timer{
color:#ff5252;
font-size:14px;
margin-top:5px;
}

/* EXTRA TAGS */
.special{
color:#ffca28;
font-weight:bold;
}

.festival{
color:#81d4fa;
}

/* ADD TO CART BUTTON */
.btn{
display:block;
background:orange; /* bright orange */
color:white;
padding:10px;
margin-top:10px;
border-radius:8px;
text-decoration:none;
transition:0.3s;
font-weight:bold;
}

.btn:hover{
background:#ff9800;
}
</style>

<script>
function countdown(end,id){
var countDownDate=new Date(end).getTime();
var x=setInterval(function(){
var now=new Date().getTime();
var distance=countDownDate-now;
var hours=Math.floor((distance%(1000*60*60*24))/(1000*60*60));
var minutes=Math.floor((distance%(1000*60*60))/(1000*60));
var seconds=Math.floor((distance%(1000*60))/1000);
document.getElementById(id).innerHTML =
"⏳ "+hours+"h "+minutes+"m "+seconds+"s";
if(distance<0){
clearInterval(x);
document.getElementById(id).innerHTML="Expired";
}
},1000);
}
</script>

</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
<div class="title">🔥 Special Offers</div>
<div class="nav-links">
<a href="index.php">🏠 Home</a>
<a href="view_plants.php">🌿 Plants</a>
<a href="cart.php">🧺 Cart</a>
<a href="user_orders.php">📦 Orders</a>
</div>
</div>

<!-- CONTAINER -->
<div class="container">

<?php while($row=mysqli_fetch_assoc($result)){ 
$id="timer".$row['id'];
?>

<div class="card">

<div class="badge">
<?php echo $row['discount_percent']; ?>% OFF
</div>

<img src="images/<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p class="price">₹<?php echo $row['price']; ?></p>

<p class="offer">₹<?php echo $row['offer_price']; ?></p>

<p class="timer" id="<?php echo $id ?>"></p>

<script>
countdown("<?php echo $row['offer_end']; ?>","<?php echo $id ?>");
</script>

<?php
if($row['is_today_special']==1){
echo "<p class='special'>⭐ Today's Special</p>";
}

if($row['festival_name']!=""){
echo "<p class='festival'>🎁 ".$row['festival_name']." Offer</p>";
}
?>

<a class="btn" href="?add=<?php echo $row['id']; ?>">🛒 Add to Cart</a>

</div>

<?php } ?>

</div>

</body>
</html>
