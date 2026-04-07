<?php
session_start();
include "db.php";

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
$username = $_SESSION['user'];

// WEATHER FILTER
$weather = isset($_GET['weather']) ? $_GET['weather'] : '';
if($weather!=""){
    $result = mysqli_query($conn,"SELECT * FROM weather_plants WHERE weather_condition='$weather'");
}else{
    $result = mysqli_query($conn,"SELECT * FROM weather_plants");
}

// ADD TO CART
if(isset($_GET['add'])){
    $plant_id = intval($_GET['add']);

    $res = mysqli_query($conn, "SELECT price FROM weather_plants WHERE id='$plant_id'");
    if(mysqli_num_rows($res) > 0){
        $plant = mysqli_fetch_assoc($res);
        $price = $plant['price'];

        // Check if already in cart
        $check = mysqli_query($conn, "SELECT * FROM cart WHERE username='$username' AND plant_id='$plant_id'");
        if(mysqli_num_rows($check) > 0){
            mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE username='$username' AND plant_id='$plant_id'");
        } else {
            mysqli_query($conn, "INSERT INTO cart(username, plant_id, quantity, price) VALUES('$username','$plant_id',1,'$price')");
        }

        header("Location: cart.php");
        exit;
    } else {
        echo "<script>alert('Plant not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Weather-Based Plants - GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* RESET */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }

/* BODY */
body{
    background: linear-gradient(135deg,#0f2f1f,#1b5e20,#2e7d32);
    color: #e8f5e9;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 40px;
    background:rgba(0,0,0,0.5);
    backdrop-filter:blur(10px);
    position:fixed;
    width:100%;
    top:0;
    z-index:100;
}
.navbar div{ font-weight:bold; font-size:22px; color:#a5ffb2; }
.nav-links a{
    color:#c8e6c9;
    text-decoration:none;
    margin-left:20px;
    transition:0.3s;
}
.nav-links a:hover{ color:#ffa500; }

/* WEATHER MENU */
.weather-menu{
    text-align:center;
    padding:20px;
    margin-top:80px;
}
.weather-menu a{
    text-decoration:none;
    margin:6px;
    padding:10px 18px;
    background:rgba(255,255,255,0.1);
    color:#c8e6c9;
    border-radius:20px;
    font-weight:bold;
    display:inline-block;
    transition:0.3s;
}
.weather-menu a:hover{
    background:#ffa500;
    color:white;
}

/* CONTAINER */
.container{
    width:90%;
    margin:auto;
    padding:20px 0;
}

/* GRID */
.plant-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

/* CARD */
.plant-card{
    background:rgba(0,0,0,0.35);
    border-radius:15px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.1);
    box-shadow:0 10px 20px rgba(0,0,0,0.5);
    transition:0.3s;
}
.plant-card:hover{
    transform:translateY(-8px) scale(1.02);
}

/* IMAGE */
.plant-card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

/* DETAILS */
.details{
    padding:15px;
}
.details h3{
    color:#a5ffb2;
    margin-bottom:8px;
}
.details p{
    font-size:14px;
    margin:5px 0;
}

/* PRICE */
.price{
    font-weight:bold;
    color:#00e676;
    margin-top:10px;
    font-size:16px;
}

/* ADD TO CART BUTTON */
.btn{
    display:block;
    text-align:center;
    background:orange;
    color:white;
    padding:10px;
    border-radius:8px;
    text-decoration:none;
    margin-top:12px;
    transition:0.3s;
}
.btn:hover{
    background:#ff9900;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div>🌿 GreenGrow</div>
    <div class="nav-links">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="shopping.php">🛒 Shop</a>
        <a href="cart.php">🧺 Cart</a>
        <a href="user_orders.php">📦 Orders</a>
    </div>
</div>

<!-- WEATHER FILTER -->
<div class="weather-menu">
    <a href="weather_plants.php">All</a>
    <a href="weather_plants.php?weather=Hot">🔥 Hot</a>
    <a href="weather_plants.php?weather=Rainy">🌧 Rainy</a>
    <a href="weather_plants.php?weather=Cool">❄ Cool</a>
    <a href="weather_plants.php?weather=Cloudy">☁ Cloudy</a>
    <a href="weather_plants.php?weather=Humid">💧 Humid</a>
</div>

<!-- CONTAINER -->
<div class="container">
<div class="plant-grid">

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<div class="plant-card">
<img src="images/<?php echo $row['image']; ?>">

<div class="details">
<h3><?php echo $row['plant_name']; ?></h3>
<p><b>📍 Location:</b> <?php echo $row['location']; ?></p>
<p><b>🌡 Temperature:</b> <?php echo $row['temperature']; ?></p>
<p><b>🌦 Weather:</b> <?php echo $row['weather_condition']; ?></p>
<p><b>💧 Humidity:</b> <?php echo $row['humidity']; ?></p>
<p><b>🌬 Wind:</b> <?php echo $row['wind_speed']; ?></p>
<p><?php echo $row['description']; ?></p>
<p class="price">₹<?php echo $row['price']; ?></p>

<a class="btn" href="?add=<?php echo $row['id']; ?>">Add to Cart</a>
</div>
</div>
<?php } ?>

</div>
</div>

</body>
</html>
