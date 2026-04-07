<?php
// index.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GreenGrow Nursery</title>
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
background:linear-gradient(135deg,#0f2f1f,#1b5e20,#2e7d32);
color:#e8f5e9;
}

/* NAVBAR */
.navbar{
position:fixed;
top:0;
width:100%;
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 40px;
background:rgba(0,0,0,0.5);
backdrop-filter:blur(10px);
border-bottom:1px solid rgba(255,255,255,0.1);
z-index:1000;
}

.logo{
font-size:24px;
font-weight:bold;
color:#a5ffb2;
}

/* NAV LINKS */
.nav-links a{
margin-left:20px;
text-decoration:none;
color:#c8e6c9;
transition:0.3s;
}

.nav-links a:hover{
color:#a5ffb2;
}

/* SIDEBAR */
.sidebar{
position:fixed;
top:70px;
left:0;
width:220px;
height:100%;
background:rgba(0,0,0,0.6);
backdrop-filter:blur(12px);
padding:20px;
border-right:1px solid rgba(255,255,255,0.1);
}

.sidebar h3{
color:#a5ffb2;
margin-bottom:10px;
border-bottom:1px solid #2e7d32;
padding-bottom:5px;
}

.sidebar a{
display:block;
color:#c8e6c9;
text-decoration:none;
padding:10px;
margin:8px 0;
border-radius:6px;
transition:0.3s;
}

.sidebar a:hover{
background:#1b5e20;
color:#a5ffb2;
}

/* MAIN */
.main{
margin-left:240px;
padding:120px 40px;
}

/* HERO */
.hero{
max-width:700px;
margin-bottom:50px;
animation:fadeIn 1.2s ease-in-out;
}

@keyframes fadeIn{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

.hero h1{
font-size:48px;
margin-bottom:20px;
color:#a5ffb2;
}

.hero p{
font-size:18px;
color:#c8e6c9;
margin-bottom:25px;
}

/* BUTTON */
.btn{
padding:12px 25px;
background:#2e7d32;
border:none;
border-radius:6px;
color:white;
cursor:pointer;
transition:0.3s;
}

.btn:hover{
background:#66bb6a;
}

/* MODULE GRID */
.modules{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
}

/* CARD */
.module-card{
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
border-radius:15px;
padding:25px;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 10px 30px rgba(0,0,0,0.5);
text-align:center;
transition:0.3s;
display:flex;
flex-direction:column;
justify-content:space-between;
}

.module-card:hover{
transform:translateY(-10px) scale(1.03);
}

/* CARD TEXT */
.module-card h3{
color:#a5ffb2;
margin-bottom:10px;
}

.module-card p{
color:#c8e6c9;
font-size:14px;
margin-bottom:20px;
}

/* BUTTON LINK */
.module-card a{
text-decoration:none;
background:#2e7d32;
color:white;
padding:10px;
border-radius:6px;
transition:0.3s;
}

.module-card a:hover{
background:#66bb6a;
}

/* FOOTER */
.footer{
margin-top:50px;
text-align:center;
color:#aaa;
font-size:14px;
}

/* RESPONSIVE */
@media(max-width:768px){
.sidebar{
width:180px;
}
.main{
margin-left:190px;
}
.hero h1{
font-size:32px;
}
}

</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
<div class="logo">🌿 GreenGrow</div>
<div class="nav-links">
<a href="index.php">Home</a>
<a href="view_plants.php">Plants</a>
<a href="about.php">About</a>
<a href="contact.php">Contact</a>
<a href="help.php">Help</a>
</div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">

<h3>User Panel</h3>
<a href="login.php">🔐 Login</a>
<a href="register.php">📝 Register</a>

<h3>Admin Panel</h3>
<a href="admin_login.php">⚙️ Admin Login</a>

</div>

<!-- MAIN -->
<div class="main">

<!-- HERO -->
<div class="hero">
<h1>Welcome to GreenGrow 🌱</h1>
<p>Your smart nursery platform to explore, buy, and grow plants with ease.</p>

<button class="btn" onclick="window.location.href='view_plants.php'">
Explore Plants
</button>
</div>

<!-- MODULES -->
<h2 style="margin-bottom:20px;color:#a5ffb2;">Our Modules</h2>

<div class="modules">

<div class="module-card">
<h3>👤 User Module</h3>
<p>Register, login, browse plants, place orders, and track your purchases.</p>
<a href="register.php">Start Now</a>
</div>

<div class="module-card">
<h3>⚙️ Admin Panel</h3>
<p>Manage plants, orders, users, and generate reports efficiently.</p>
<a href="admin_login.php">Go to Admin</a>
</div>

<div class="module-card">
<h3>🌿 Plant Catalog</h3>
<p>Explore a wide range of plants with detailed information.</p>
<a href="view_plants.php">View Plants</a>
</div>

<div class="module-card">
<h3>📞 Contact</h3>
<p>Reach us for support, feedback, or gardening advice.</p>
<a href="contact.php">Contact Us</a>
</div>

<div class="module-card">
<h3>❓ Help</h3>
<p>Get FAQs, guides, and troubleshooting support.</p>
<a href="help.php">Help Center</a>
</div>

</div>

<!-- FOOTER -->
<div class="footer">
© <?php echo date("Y"); ?> GreenGrow Nursery | All Rights Reserved
</div>

</div>

</body>
</html>
