<?php
include("db.php");

if(isset($_POST['add_offer'])){

$plant_id=$_POST['plant_id'];
$discount=$_POST['discount'];
$start=$_POST['start'];
$end=$_POST['end'];
$festival=$_POST['festival'];
$today=$_POST['today'];

$get=mysqli_query($conn,"SELECT price FROM plants WHERE id=$plant_id");
$row=mysqli_fetch_assoc($get);

$price=$row['price'];

$offer_price=$price-($price*$discount/100);

mysqli_query($conn,"UPDATE plants SET
discount_percent='$discount',
offer_price='$offer_price',
offer_start='$start',
offer_end='$end',
festival_name='$festival',
is_today_special='$today'
WHERE id=$plant_id");

echo "<script>alert('Offer Added')</script>";
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Offers</title>

<style>

body{
font-family:Arial;
background:#e8f5e9;
margin:0;
}

/* HEADER */

.header{
background:#2e7d32;
color:white;
padding:15px 25px;
display:flex;
justify-content:space-between;
align-items:center;
font-size:20px;
font-weight:bold;
}

.back-btn{
background:white;
color:#2e7d32;
padding:6px 12px;
border-radius:5px;
text-decoration:none;
font-size:14px;
font-weight:bold;
}

.back-btn:hover{
background:#c8e6c9;
}

/* CONTAINER */

.container{
width:400px;
margin:auto;
background:white;
padding:20px;
margin-top:40px;
border-radius:10px;
box-shadow:0 0 10px gray;
}

input,select{
width:100%;
padding:10px;
margin:8px 0;
}

button{
background:green;
color:white;
padding:10px;
border:none;
cursor:pointer;
width:100%;
}

button:hover{
background:#1b5e20;
}

h2{
text-align:center;
}

</style>

</head>

<body>

<div class="header">

<div>🎁 Admin Offer Management</div>

<a class="back-btn" href="admin_dashboard.php">⬅ Back to Dashboard</a>

</div>

<div class="container">

<h2>Add Offer</h2>

<form method="POST">

<select name="plant_id">

<?php

$res=mysqli_query($conn,"SELECT * FROM plants");

while($row=mysqli_fetch_assoc($res)){

echo "<option value=".$row['id'].">".$row['name']."</option>";

}

?>

</select>

<input type="number" name="discount" placeholder="Discount %">

<label>Offer Start</label>

<input type="datetime-local" name="start">

<label>Offer End</label>

<input type="datetime-local" name="end">

<input type="text" name="festival" placeholder="Festival Name">

<select name="today">

<option value="0">No</option>
<option value="1">Today's Special</option>

</select>

<button name="add_offer">Add Offer</button>

</form>

</div>

</body>
</html>
