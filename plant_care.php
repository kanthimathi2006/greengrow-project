<?php
include "db.php";
$result = mysqli_query($conn,"SELECT * FROM plant_care");
?>

<!DOCTYPE html>
<html>
<head>

<title>Plant Care Guide - GreenGrow</title>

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
}

/* SECTION CARD */
.section{
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
margin-bottom:30px;
border-radius:15px;
overflow:hidden;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 10px 30px rgba(0,0,0,0.5);
transition:0.3s;
}

.section:hover{
transform:scale(1.01);
}

/* TITLE */
.title{
background:rgba(76,175,80,0.4);
color:#a5ffb2;
padding:15px;
font-size:20px;
font-weight:bold;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
}

th{
padding:15px;
text-align:left;
color:#a5ffb2;
width:200px;
border-bottom:1px solid rgba(255,255,255,0.1);
}

td{
padding:15px;
border-bottom:1px solid rgba(255,255,255,0.05);
line-height:1.6;
color:#e8f5e9;
}

/* RESPONSIVE */
@media(max-width:768px){
th{
width:120px;
font-size:14px;
}
td{
font-size:14px;
}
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

<!-- CONTAINER -->
<div class="container">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="section">

<div class="title">
🌱 <?php echo $row['category']; ?>
</div>

<table>

<tr>
<th>📏 Measurements</th>
<td><?php echo $row['measurement']; ?></td>
</tr>

<tr>
<th>💡 Tips</th>
<td><?php echo $row['tips']; ?></td>
</tr>

<tr>
<th>🌿 Advantages</th>
<td><?php echo $row['advantages']; ?></td>
</tr>

<tr>
<th>⚠️ Avoid</th>
<td><?php echo $row['avoid']; ?></td>
</tr>

</table>

</div>

<?php } ?>

</div>

</body>
</html>
