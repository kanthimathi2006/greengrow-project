<?php
session_start();

$conn = mysqli_connect("localhost","root","","greengrow");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* RESET */
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

/* BODY */
body{
background: linear-gradient(135deg,#0f2f1f,#1b5e20,#2e7d32);
color:#e8f5e9;
min-height:100vh;
}

/* SIDEBAR */
.sidebar{
width:250px;
height:100vh;
background:rgba(0,50,0,0.95);
position:fixed;
left:0;
top:0;
padding-top:25px;
box-shadow:2px 0 15px rgba(0,0,0,0.4);
}

.sidebar h2{
color:#a5ffb2;
text-align:center;
margin-bottom:35px;
font-size:24px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
font-size:15px;
border-radius:6px;
transition:0.3s;
}

.sidebar a:hover{
background:#2e7d32;
}

/* HEADER */
.header{
margin-left:250px;
padding:20px 30px;
background:rgba(46,125,50,0.85);
color:white;
font-size:20px;
box-shadow:0 2px 10px rgba(0,0,0,0.3);
}

/* MAIN */
.main{
margin-left:250px;
padding:30px;
}

/* GRID */
.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
}

/* CARDS */
.card{
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
border-radius:15px;
border:1px solid rgba(255,255,255,0.1);
padding:25px;
box-shadow:0 10px 30px rgba(0,0,0,0.5);
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
}

/* CARD HEADINGS */
.card h3{
color:#a5ffb2;
margin-bottom:15px;
}

/* CARD NUMBERS */
.card h2{
margin:0;
color:#d0ffd6;
}

/* MANAGEMENT BUTTON */
.manage-btn{
display:inline-block;
margin-top:12px;
padding:10px 16px;
background:#2e7d32;
color:white;
text-decoration:none;
border-radius:8px;
transition:0.3s;
}

.manage-btn:hover{
background:#1b5e20;
}

/* USER LIST */
.user-list{
max-height:200px;
overflow:auto;
margin-top:10px;
}

.user-list div{
padding:6px 0;
border-bottom:1px solid rgba(255,255,255,0.2);
color:#d0ffd6;
}

/* RESPONSIVE */
@media(max-width:768px){
.sidebar{
width:180px;
padding-top:20px;
}
.header{
margin-left:180px;
padding:15px 20px;
font-size:18px;
}
.main{
margin-left:180px;
padding:20px;
}
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h2>🌿 GreenGrow</h2>
<a href="admin_dashboard.php">🏠 Dashboard</a>
<a href="plant_management.php">🌱 Plant Management</a>
<a href="user_management.php">👤 User Management</a>
<a href="admin_season_plants.php">🌦 Season Plants</a>
<a href="admin_weather_plants.php">☁ Weather Plants</a>
<a href="admin_orders.php">🛒 Orders</a>



<a href="logout.php">🚪 Logout</a>
</div>

<!-- HEADER -->
<div class="header">
Welcome Admin 🌱
</div>

<!-- MAIN CONTENT -->
<div class="main">

<div class="grid">
<!-- TOTAL USERS -->
<div class="card">
<h3>Total Users</h3>
<?php
$res=mysqli_query($conn,"SELECT COUNT(*) as total FROM users");
$row=mysqli_fetch_assoc($res);
echo "<h2>".$row['total']."</h2>";
?>
</div>

<!-- TOTAL ORDERS -->
<div class="card">
<h3>Total Orders</h3>
<?php
$result=mysqli_query($conn,"SHOW TABLES LIKE 'orders'");
if(mysqli_num_rows($result)>0){
$res=mysqli_query($conn,"SELECT COUNT(*) as total FROM orders");
$row=mysqli_fetch_assoc($res);
echo "<h2>".$row['total']."</h2>";
}else{
echo "<h2>0</h2>";
}
?>
</div>

<!-- TOTAL PLANTS -->
<div class="card">
<h3>Total Plants</h3>
<?php
$res=mysqli_query($conn,"SELECT COUNT(*) as total FROM plants");
$row=mysqli_fetch_assoc($res);
echo "<h2>".$row['total']."</h2>";
?>
</div>
</div>

<!-- USER MANAGEMENT -->
<div class="card">
<h3>👤 Registered Users</h3>
<div class="user-list">
<?php
$res=mysqli_query($conn,"SELECT username FROM users");
while($row=mysqli_fetch_assoc($res)){
echo "<div>".$row['username']."</div>";
}
?>
</div>
</div>

<!-- SEASON MANAGEMENT -->
<div class="card">
<h3>🌱 Season Plant Management</h3>
<p>Admin can manage plants based on seasons like Summer, Winter, Rainy.</p>
<a class="manage-btn" href="admin_season_plants.php">Manage Season Plants</a>
</div>

<!-- WEATHER MANAGEMENT -->
<div class="card">
<h3>🌦 Weather Plant Management</h3>
<p>Admin can recommend plants based on weather conditions.</p>
<a class="manage-btn" href="admin_weather_plants.php">Manage Weather Plants</a>
</div>

</div>
</body>
</html>
