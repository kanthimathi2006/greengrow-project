<?php
include "db.php";
$id=$_GET['id'];
$result=mysqli_query($conn,"SELECT * FROM location_plants WHERE id=$id");
$row=mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $row['plant_name']; ?></title>
<style>
body{font-family:Segoe UI;background:#f4f6f8;margin:0;text-align:center;}
.details{width:60%;margin:auto;text-align:center;margin-top:40px;}
.details img{width:300px;border-radius:10px;}
a{display:inline-block;margin-top:15px;padding:8px 15px;background:#28a745;color:white;text-decoration:none;border-radius:6px;}
</style>
</head>
<body>

<div class="details">
<h1><?php echo $row['plant_name']; ?></h1>
<img src="uploads/<?php echo $row['image']; ?>">
<p><?php echo $row['description']; ?></p>
<a href="detect_location.php">⬅ Back</a>
</div>

</body>
</html>