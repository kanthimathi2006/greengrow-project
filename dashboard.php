<?php
session_start();

// LOGIN CHECK
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GreenGrow Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

/* BODY - FULL DARK GREEN */
body{
    display:flex;
    height:100vh;
    background:linear-gradient(135deg,#0f2f1f,#1b5e20,#2e7d32);
    color:#e8f5e9;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    background:rgba(0,0,0,0.3);
    backdrop-filter:blur(10px);
    padding:20px;
    border-right:1px solid rgba(255,255,255,0.1);
}

.sidebar h2{
    text-align:center;
    margin-bottom:25px;
    color:#a5ffb2;
    font-size:24px;
}

/* MENU */
.sidebar a{
    display:block;
    padding:12px 15px;
    margin:10px 0;
    color:#c8e6c9;
    text-decoration:none;
    border-radius:8px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(76,175,80,0.3);
    transform:translateX(6px);
}

/* LOGOUT */
.logout{
    background:#c62828;
    text-align:center;
}

.logout:hover{
    background:#e53935;
}

/* MAIN */
.main{
    flex:1;
    padding:25px;
}

/* TOPBAR */
.topbar{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
    padding:18px 25px;
    border-radius:12px;
    margin-bottom:25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border:1px solid rgba(255,255,255,0.1);
}

/* CARDS GRID */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
}

/* CARD - DARK GLASS */
.card{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    padding:22px;
    border-radius:15px;
    border:1px solid rgba(255,255,255,0.1);
    transition:0.4s;
    cursor:pointer;
    position:relative;
    overflow:hidden;
}

/* HOVER */
.card:hover{
    transform:translateY(-8px) scale(1.03);
    background:rgba(76,175,80,0.15);
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

/* GLOW EFFECT */
.card::before{
    content:"";
    position:absolute;
    width:150px;
    height:150px;
    background:rgba(76,175,80,0.2);
    top:-40px;
    right:-40px;
    border-radius:50%;
}

/* TEXT */
.card h3{
    color:#a5ffb2;
    margin-bottom:10px;
}

.card p{
    color:#c8e6c9;
    font-size:14px;
}

/* LINK */
.card a{
    text-decoration:none;
    color:inherit;
    display:block;
}

/* RESPONSIVE */
@media(max-width:768px){
    .sidebar{
        display:none;
    }
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🌱 GreenGrow</h2>

    <a href="">🏠 Dashboard</a>
    <a href="shopping.php">🛒 Shopping</a>
    <a href="plant_care.php">🧑‍🌾 Plant Care</a>
    <a href="weather_plants.php">🌦 Weather Plants</a>
    <a href="season_plants.php">📅 Season Plants</a>
    <a href="user_orders.php">📦 Orders</a>
    <a href="offers.php">🏷 Offers</a>
    
    <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h2>Welcome, <?php echo $user; ?> 👋</h2>
        <span>🌿 Eco Dashboard</span>
    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card">
            <a href="shopping.php">
                <h3>🛒 Shopping</h3>
                <p>Buy plants and gardening essentials.</p>
            </a>
        </div>

        <div class="card">
            <a href="plant_care.php">
                <h3>🧑‍🌾 Plant Care</h3>
                <p>Learn plant maintenance tips.</p>
            </a>
        </div>

        
        <div class="card">
            <a href="weather_plants.php">
                <h3>🌦 Weather</h3>
                <p>Plants based on climate.</p>
            </a>
        </div>

        <div class="card">
            <a href="season_plants.php">
                <h3>📅 Season</h3>
                <p>Best seasonal plants.</p>
            </a>
        </div>

        <div class="card">
            <a href="user_orders.php">
                <h3>📦 Orders</h3>
                <p>Track your purchases.</p>
            </a>
        </div>

        <div class="card">
            <a href="offers.php">
                <h3>🏷 Offers</h3>
                <p>Latest discounts & deals.</p>
            </a>
        </div>

       
        </div>
        <div class="card">
            <a href="logout.php">
                <h3>Logout</h3>
                <p>Exit your Dashboard.</p>
            </a>
        </div>


    </div>

</div>

</body>
</html>
