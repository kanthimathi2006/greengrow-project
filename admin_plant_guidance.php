<?php
include("db.php");

/* ADD PLANT */

if(isset($_POST['add'])){

$plant=$_POST['plant_name'];
$season=$_POST['season'];
$soil=$_POST['soil'];
$sunlight=$_POST['sunlight'];
$watering=$_POST['watering'];
$fertilizer=$_POST['fertilizer'];
$description=$_POST['description'];

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"images/".$image);

mysqli_query($conn,"INSERT INTO plant_guidance
(plant_name,season,soil_type,sunlight,watering,fertilizer,description,image)
VALUES
('$plant','$season','$soil','$sunlight','$watering','$fertilizer','$description','$image')");
}

/* DELETE */

if(isset($_GET['delete'])){
$id=$_GET['delete'];
mysqli_query($conn,"DELETE FROM plant_guidance WHERE id=$id");
}

/* UPDATE */

if(isset($_POST['update'])){

$id=$_POST['id'];

$plant=$_POST['plant_name'];
$season=$_POST['season'];
$soil=$_POST['soil'];
$sunlight=$_POST['sunlight'];
$watering=$_POST['watering'];
$fertilizer=$_POST['fertilizer'];
$description=$_POST['description'];

mysqli_query($conn,"UPDATE plant_guidance SET
plant_name='$plant',
season='$season',
soil_type='$soil',
sunlight='$sunlight',
watering='$watering',
fertilizer='$fertilizer',
description='$description'
WHERE id=$id");
}

/* SEARCH + FILTER */

$search="";
$season_filter="";

if(isset($_GET['search'])){
$search=$_GET['search'];
}

if(isset($_GET['season'])){
$season_filter=$_GET['season'];
}

$query="SELECT * FROM plant_guidance WHERE 1";

if($search!=""){
$query.=" AND plant_name LIKE '%$search%'";
}

if($season_filter!=""){
$query.=" AND season='$season_filter'";
}

$result=mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Plant Guidance</title>

<style>

body{
font-family:Arial;
background:#f0f8f0;
margin:0;
}

.container{
width:500px;
margin:auto;
background:white;
padding:20px;
margin-top:30px;
border-radius:10px;
box-shadow:0 0 10px gray;
}

input,select,textarea{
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
}

.search-box{
width:90%;
margin:auto;
margin-top:30px;
display:flex;
gap:10px;
}

.search-box input,select{
padding:10px;
}

table{
width:90%;
margin:auto;
margin-top:20px;
border-collapse:collapse;
background:white;
}

th,td{
border:1px solid gray;
padding:10px;
text-align:center;
}

img{
width:60px;
}

.edit{
background:orange;
color:white;
padding:5px 10px;
text-decoration:none;
}

.delete{
background:red;
color:white;
padding:5px 10px;
text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<h2>Add Plant Guidance</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="plant_name" placeholder="Plant Name" required>

<select name="season">
<option value="">Select Season</option>
<option>Summer</option>
<option>Winter</option>
<option>Rainy</option>
<option>All Season</option>
</select>

<input type="text" name="soil" placeholder="Soil Type">

<input type="text" name="sunlight" placeholder="Sunlight">

<input type="text" name="watering" placeholder="Watering">

<input type="text" name="fertilizer" placeholder="Fertilizer">

<textarea name="description" placeholder="Description"></textarea>

<input type="file" name="image" required>

<button name="add">Add Plant</button>

</form>

</div>

<!-- SEARCH + FILTER -->

<form method="GET" class="search-box">

<input type="text" name="search" placeholder="Search Plant">

<select name="season">
<option value="">Filter Season</option>
<option>Summer</option>
<option>Winter</option>
<option>Rainy</option>
<option>All Season</option>
</select>

<button type="submit">Apply</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Plant</th>
<th>Image</th>
<th>Season</th>
<th>Action</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['plant_name']; ?></td>

<td>
<img src="images/<?php echo $row['image']; ?>">
</td>

<td><?php echo $row['season']; ?></td>

<td>

<a class="edit" href="?edit=<?php echo $row['id']; ?>">Edit</a>

<a class="delete" href="?delete=<?php echo $row['id']; ?>">Delete</a>

</td>

</tr>

<?php } ?>

</table>

<?php

/* EDIT FORM */

if(isset($_GET['edit'])){

$id=$_GET['edit'];

$res=mysqli_query($conn,"SELECT * FROM plant_guidance WHERE id=$id");

$data=mysqli_fetch_assoc($res);

?>

<div class="container">

<h2>Edit Plant</h2>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $data['id']; ?>">

<input type="text" name="plant_name" value="<?php echo $data['plant_name']; ?>">

<input type="text" name="season" value="<?php echo $data['season']; ?>">

<input type="text" name="soil" value="<?php echo $data['soil_type']; ?>">

<input type="text" name="sunlight" value="<?php echo $data['sunlight']; ?>">

<input type="text" name="watering" value="<?php echo $data['watering']; ?>">

<input type="text" name="fertilizer" value="<?php echo $data['fertilizer']; ?>">

<textarea name="description"><?php echo $data['description']; ?></textarea>

<button name="update">Update</button>

</form>

</div>

<?php } ?>

</body>
</html>