<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

/* ADD PLANT */
if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn, $_POST['plant_name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $temp = $_POST['temperature'];
    $weather = $_POST['weather_condition'];
    $humidity = $_POST['humidity'];
    $wind = $_POST['wind_speed'];
    $price = $_POST['price'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $folder = "images/".$image;
    move_uploaded_file($tmp,$folder);

    mysqli_query($conn,"INSERT INTO weather_plants
    (plant_name,location,temperature,weather_condition,humidity,wind_speed,price,description,image)
    VALUES('$name','$location','$temp','$weather','$humidity','$wind','$price','$desc','$image')");

    header("Location: admin_weather_plants.php");
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $res = mysqli_query($conn,"SELECT image FROM weather_plants WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if($row && file_exists("images/".$row['image'])){ unlink("images/".$row['image']); }
    mysqli_query($conn,"DELETE FROM weather_plants WHERE id='$id'");
    header("Location: admin_weather_plants.php");
}

$result = mysqli_query($conn,"SELECT * FROM weather_plants ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Weather Plant Management | GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* BODY */
body{
    font-family:'Segoe UI',sans-serif;
    margin:0;
    padding:0;
    background: linear-gradient(135deg,#0f2f1f,#1b5e20,#2e7d32);
    color:#e8f5e9;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 25px;
    background:#1b5e20;
    font-size:22px;
    font-weight:bold;
    box-shadow:0 4px 12px rgba(0,0,0,0.5);
    border-radius:0 0 10px 10px;
}

.back-btn{
    background:#2e7d32;
    color:white;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.back-btn:hover{
    background:#66bb6a;
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:20px auto;
    padding:15px;
}

/* FORM BOX */
.form-box{
    background: rgba(0,50,0,0.85);
    backdrop-filter: blur(12px);
    padding:20px;
    border-radius:12px;
    margin-bottom:25px;
    border:1px solid rgba(255,255,255,0.1);
    box-shadow:0 6px 20px rgba(0,0,0,0.4);
}

.form-box h3{
    margin-top:0;
    color:#a5ffb2;
}

.form-box input, .form-box select, .form-box textarea{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:6px;
    border:none;
    background: rgba(255,255,255,0.15);
    color:white;
    outline:none;
}

.form-box input::placeholder, .form-box textarea::placeholder{
    color:#c8e6c9;
}

.form-box input[type="submit"]{
    background:#2e7d32;
    cursor:pointer;
    transition:0.3s;
}

.form-box input[type="submit"]:hover{
    background:#66bb6a;
}

/* IMAGE PREVIEW */
img{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:5px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 6px 20px rgba(0,0,0,0.4);
}

th, td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.2);
}

th{
    background:#2e7d32;
    color:white;
}

tr:nth-child(even){
    background: rgba(0,50,0,0.8);
}

tr:nth-child(odd){
    background: rgba(0,50,0,0.6);
}

/* DELETE BUTTON */
.delete{
    color:white;
    background:red;
    padding:5px 10px;
    border-radius:5px;
    text-decoration:none;
    transition:0.3s;
}

.delete:hover{
    background:#ff5252;
}

/* SCROLLING TABLE */
table {
    display: block;
    overflow-x: auto;
    white-space: nowrap;
}
</style>
</head>
<body>

<div class="header">
    <div>🌦 Weather Plant Management</div>
    <a class="back-btn" href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

<div class="container">

<!-- ADD PLANT FORM -->
<div class="form-box">
<h3>Add Weather Plant</h3>
<form method="POST" enctype="multipart/form-data">
<input type="text" name="plant_name" placeholder="Plant Name" required>
<input type="text" name="location" placeholder="Location (Example: Madurai)" required>
<input type="text" name="temperature" placeholder="Temperature (Example: 30°C)" required>
<select name="weather_condition" required>
<option value="">Select Weather Condition</option>
<option value="Hot">Hot</option>
<option value="Rainy">Rainy</option>
<option value="Cloudy">Cloudy</option>
<option value="Cool">Cool</option>
<option value="Humid">Humid</option>
</select>
<input type="text" name="humidity" placeholder="Humidity (Example: 70%)" required>
<input type="text" name="wind_speed" placeholder="Wind Speed (Example: 10 km/h)" required>
<input type="number" name="price" placeholder="Plant Price" required>
<textarea name="description" placeholder="Plant Description"></textarea>
<input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>
<input type="submit" name="add" value="Add Plant">
</form>
</div>

<!-- VIEW PLANTS TABLE -->
<table>
<tr>
<th>ID</th>
<th>Image</th>
<th>Plant</th>
<th>Location</th>
<th>Temp</th>
<th>Weather</th>
<th>Humidity</th>
<th>Wind</th>
<th>Price</th>
<th>Description</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><img src="images/<?php echo $row['image']; ?>"></td>
<td><?php echo $row['plant_name']; ?></td>
<td><?php echo $row['location']; ?></td>
<td><?php echo $row['temperature']; ?></td>
<td><?php echo $row['weather_condition']; ?></td>
<td><?php echo $row['humidity']; ?></td>
<td><?php echo $row['wind_speed']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td><?php echo $row['description']; ?></td>
<td>
<a class="delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this plant?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>
