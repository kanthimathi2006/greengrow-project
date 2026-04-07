<?php
$conn = mysqli_connect("localhost","root","","greengrow");

$season = "";

if(isset($_GET['season'])){
    $season = $_GET['season'];

    $query = "SELECT * FROM season_plants 
              WHERE season='$season' OR season='All Season'";

    $result = mysqli_query($conn,$query);
} else {
    $query = "SELECT * FROM season_plants";
    $result = mysqli_query($conn,$query);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Season Based Plants - GreenGrow</title>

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

/* TITLE */
.title{
font-size:22px;
font-weight:bold;
color:#a5ffb2;
}

/* SEASON FILTER */
.season-box{
text-align:center;
padding:25px;
background:rgba(255,255,255,0.08);
backdrop-filter:blur(10px);
border-bottom:1px solid rgba(255,255,255,0.1);
}

.season-box a{
text-decoration:none;
background:rgba(255,255,255,0.1);
color:#c8e6c9;
padding:10px 20px;
margin:6px;
border-radius:20px;
font-weight:bold;
display:inline-block;
transition:0.3s;
}

.season-box a:hover{
background:#2e7d32;
color:white;
}

/* CONTAINER */
.container{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:25px;
padding:40px;
}

/* CARD */
.card{
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
border-radius:15px;
overflow:hidden;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 10px 30px rgba(0,0,0,0.5);
transition:0.3s;
text-align:center;
}

.card:hover{
transform:translateY(-8px) scale(1.03);
}

/* IMAGE */
.card img{
width:100%;
height:150px;
object-fit:cover;
}

/* CONTENT */
.card h3{
color:#a5ffb2;
margin:10px 0 5px;
}

.card p{
font-size:14px;
padding:0 10px 10px;
}

/* BUTTON */
.view-btn{
display:inline-block;
margin-bottom:15px;
padding:8px 18px;
background:#2e7d32;
color:#fff;
font-weight:bold;
border:none;
border-radius:10px;
cursor:pointer;
text-decoration:none;
transition:0.3s;
}

.view-btn:hover{
background:#1b5e20;
}

/* RESPONSIVE */
@media(max-width:768px){
.container{
padding:20px;
}
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
<div class="title">🌿 Season Based Plants</div>
<div class="nav-links">
<a href="dashboard.php">🏠 Dashboard</a>
<a href="shopping.php">🛒 Shop</a>
<a href="cart.php">🧺 Cart</a>
<a href="user_orders.php">📦 Orders</a>
</div>
</div>

<!-- SEASON FILTER -->
<div class="season-box">
<a href="season_plants.php">All</a>
<a href="?season=Summer">☀ Summer</a>
<a href="?season=Winter">❄ Winter</a>
<a href="?season=Rainy">🌧 Rainy</a>
</div>

<!-- CONTAINER -->
<div class="container">

<?php
if(isset($result) && mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)){
?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['plant_name']; ?>">

<h3><?php echo $row['plant_name']; ?></h3>

<p><?php echo $row['description']; ?></p>

<!-- 🔥 MODIFIED BUTTON -->
<a class="view-btn" href="shopping.php?plant_id=<?php echo $row['id']; ?>">
👁 View Plant
</a>

</div>

<?php
}
} else {
    echo "<p style='text-align:center;color:#fff;'>No plants available.</p>";
}
?>

</div>

</body>
</html>
