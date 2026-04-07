<?php
include("db.php");

$search="";
$season="";

if(isset($_GET['search'])){
$search=$_GET['search'];
}

if(isset($_GET['season'])){
$season=$_GET['season'];
}

$query="SELECT * FROM plant_guidance WHERE 1";

if($search!=""){
$query.=" AND plant_name LIKE '%$search%'";
}

if($season!=""){
$query.=" AND season='$season'";
}

$result=mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>

<head>

<title>Plant Guidance</title>

<style>

body{
margin:0;
font-family:Arial;
background:url('images/plant-bg.jpg');
background-size:cover;
background-attachment:fixed;
}

.overlay{
background:rgba(0,0,0,0.7);
min-height:100vh;
padding:40px;
}

h1{
text-align:center;
color:white;
}

.search-box{
text-align:center;
margin:30px;
}

.search-box input,select{
padding:10px;
width:200px;
margin:5px;
border:none;
border-radius:5px;
}

.search-box button{
padding:10px 20px;
background:green;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

.container{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
}

.card{
background:white;
border-radius:10px;
overflow:hidden;
box-shadow:0 5px 10px black;
}

.card img{
width:100%;
height:200px;
object-fit:cover;
}

.card-body{
padding:15px;
}

.card-body h3{
color:green;
margin:0;
}

.card-body p{
font-size:14px;
}

</style>

</head>

<body>

<div class="overlay">

<h1>Plant Guidance</h1>

<div class="search-box">

<form method="GET">

<input type="text" name="search" placeholder="Search Plant">

<select name="season">

<option value="">All Seasons</option>
<option>Summer</option>
<option>Winter</option>
<option>Rainy</option>
<option>All Season</option>

</select>

<button type="submit">Search</button>

</form>

</div>

<div class="container">

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<div class="card-body">

<h3><?php echo $row['plant_name']; ?></h3>

<p><b>Season:</b> <?php echo $row['season']; ?></p>

<p><b>Soil:</b> <?php echo $row['soil_type']; ?></p>

<p><b>Sunlight:</b> <?php echo $row['sunlight']; ?></p>

<p><b>Watering:</b> <?php echo $row['watering']; ?></p>

<p><b>Fertilizer:</b> <?php echo $row['fertilizer']; ?></p>

<p><?php echo $row['description']; ?></p>

</div>

</div>

<?php
}
}else{

echo "<h2 style='color:white;text-align:center;'>No Plants Found</h2>";

}

?>

</div>

</div>

</body>

</html>


