<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us - GreenGrow</title>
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
line-height:1.6;
min-height:100vh;
}

/* NAVBAR */
.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 40px;
background:rgba(0,50,0,0.85);
position:fixed;
width:100%;
top:0;
z-index:100;
box-shadow:0 4px 10px rgba(0,0,0,0.3);
}

.logo{
font-size:24px;
font-weight:bold;
color:#a5ffb2;
}

.nav-links a{
color:white;
margin-left:20px;
text-decoration:none;
transition:0.3s;
}

.nav-links a:hover{
color:#c8ffc8;
}

/* MAIN CONTENT */
.main{
margin-top:100px;
padding:40px;
max-width:900px;
margin-left:auto;
margin-right:auto;
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
border-radius:15px;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 10px 30px rgba(0,0,0,0.5);
animation:fadeIn 1s ease-in-out;
}

/* ANIMATION */
@keyframes fadeIn{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

/* HEADINGS */
h1{
color:#a5ffb2;
margin-bottom:20px;
text-align:center;
}

/* PARAGRAPHS */
p{
margin-bottom:15px;
color:#d0ffd6;
}

/* RESPONSIVE */
@media(max-width:768px){
.main{
padding:25px;
}
.navbar{
flex-direction:column;
align-items:flex-start;
padding:15px 20px;
}
.nav-links{
margin-top:10px;
}
.nav-links a{
margin-left:0;
margin-right:15px;
}
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
<div class="logo">🌱 GreenGrow</div>
<div class="nav-links">
<a href="index.php">Home</a>
<a href="view_plants.php">View Plants</a>
<a href="about.php">About</a>
<a href="contact.php">Contact</a>
</div>
</div>

<!-- MAIN CONTENT -->
<div class="main">
<h1>About GreenGrow 🌿</h1>

<p>
GreenGrow Nursery is a plant-based initiative created to promote greenery and sustainable living. 
Our nursery provides a wide variety of plants including flowering plants, indoor plants, medicinal plants, and garden plants.
</p>

<p>
Our mission is to encourage people to grow more plants and create a greener environment. 
Plants improve air quality, beautify surroundings, and support a healthy lifestyle.
</p>

<p>
GreenGrow also focuses on providing high-quality seeds and healthy plants at affordable prices. 
We believe that every home should have plants to maintain ecological balance and promote environmental awareness.
</p>

<p>
Through our platform, customers can explore different plant categories, learn about plant care, 
and choose the best plants for their home gardens and landscapes.
</p>
</div>

</body>
</html>
