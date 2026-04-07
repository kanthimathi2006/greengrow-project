<?php
session_start();
$conn = mysqli_connect("localhost","root","","greengrow");

if(!$conn){ die("Connection failed: ".mysqli_connect_error()); }
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }

$msg = "";

// DELETE PLANT
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $res = mysqli_query($conn, "SELECT image FROM season_plants WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if($row && file_exists("images/".$row['image'])){ unlink("images/".$row['image']); }
    mysqli_query($conn, "DELETE FROM season_plants WHERE id=$id");
    $msg = "Plant deleted successfully!";
}

// EDIT PLANT
if(isset($_POST['edit_plant'])){
    $id = intval($_POST['id']);
    $plant_name = mysqli_real_escape_string($conn, $_POST['plant_name']);
    $season = mysqli_real_escape_string($conn, $_POST['season']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $res = mysqli_query($conn,"SELECT image FROM season_plants WHERE id=$id");
        $row = mysqli_fetch_assoc($res);
        if($row && file_exists("images/".$row['image'])){ unlink("images/".$row['image']); }

        $image_name = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/".$image_name);

        mysqli_query($conn,"UPDATE season_plants 
        SET plant_name='$plant_name', season='$season', description='$description', image='$image_name'
        WHERE id=$id");

    } else {

        mysqli_query($conn,"UPDATE season_plants 
        SET plant_name='$plant_name', season='$season', description='$description'
        WHERE id=$id");

    }

    $msg = "Plant updated successfully!";
}

// ADD PLANT
if(isset($_POST['add_plant'])){
    $plant_name = mysqli_real_escape_string($conn,$_POST['plant_name']);
    $season = mysqli_real_escape_string($conn,$_POST['season']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);

    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $image_name = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/".$image_name);
        mysqli_query($conn,"INSERT INTO season_plants (plant_name,season,description,image)
        VALUES ('$plant_name','$season','$description','$image_name')");
        $msg = "Plant added successfully!";
    } else {
        $msg = "Please choose an image.";
    }
}

// SEARCH & FILTER
$filterSeason = isset($_GET['season_filter']) ? $_GET['season_filter'] : '';
$searchName = isset($_GET['search_name']) ? $_GET['search_name'] : '';

$where = [];
if($filterSeason != ''){ $where[] = "season='$filterSeason'"; }
if($searchName != ''){ $where[] = "plant_name LIKE '%$searchName%'"; }

$sql = "SELECT * FROM season_plants";
if(count($where) > 0){ $sql .= " WHERE ".implode(" AND ", $where); }
$sql .= " ORDER BY id DESC";
$plants_result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Season Plant Management | GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* BODY */
body{
font-family:'Segoe UI',sans-serif;
background: linear-gradient(135deg,#0f2f1f,#1b5e20,#2e7d32);
color:#e8f5e9;
padding-bottom:30px;
margin:0;
}

/* HEADER */
header{
background: rgba(0,50,0,0.95);
backdrop-filter: blur(12px);
color:#a5ffb2;
padding:15px 30px;
display:flex;
justify-content:space-between;
align-items:center;
border-radius:0 0 12px 12px;
box-shadow:0 4px 12px rgba(0,0,0,0.4);
}

.header-title{
font-size:22px;
font-weight:bold;
}

.back-btn{
background:#2e7d32;
color:white;
padding:8px 15px;
text-decoration:none;
border-radius:5px;
font-weight:bold;
transition:0.3s;
}

.back-btn:hover{ background:#66bb6a; }

/* CONTAINER */
.container{
padding:20px;
max-width:1200px;
margin:auto;
}

/* MESSAGE */
.msg{
color:#00ffae;
text-align:center;
font-weight:bold;
margin-bottom:20px;
}

/* FORM BOX */
form{
background: rgba(255,255,255,0.08);
backdrop-filter: blur(12px);
padding:20px;
border-radius:12px;
margin-bottom:30px;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 6px 20px rgba(0,0,0,0.4);
}

input, select, textarea{
width:100%;
padding:10px;
margin:10px 0;
border-radius:6px;
border:none;
background: rgba(255,255,255,0.15);
color:white;
outline:none;
}

input::placeholder, textarea::placeholder{
color:#c8e6c9;
}

input[type="submit"]{
background:#2e7d32;
color:white;
border:none;
cursor:pointer;
padding:12px 20px;
font-weight:bold;
transition:0.3s;
}

input[type="submit"]:hover{ background:#66bb6a; }

/* IMAGE PREVIEW */
#preview{
width:100px;
height:80px;
object-fit:cover;
margin-top:10px;
border-radius:5px;
display:none;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
margin-top:20px;
background: rgba(0,50,0,0.6);
backdrop-filter:blur(10px);
border-radius:8px;
overflow:hidden;
}

th, td{
padding:12px;
text-align:center;
border-bottom:1px solid rgba(255,255,255,0.1);
}

th{
background:#2e7d32;
color:white;
}

tr:nth-child(even){ background: rgba(0,50,0,0.7); }
tr:nth-child(odd){ background: rgba(0,50,0,0.55); }

img{ width:80px; height:60px; border-radius:5px; object-fit:cover; }

.edit-btn, .delete-btn{
padding:5px 10px;
border:none;
border-radius:5px;
text-decoration:none;
color:white;
font-weight:bold;
transition:0.3s;
}

.edit-btn{ background:#ff9800; }
.edit-btn:hover{ background:#ffc107; }

.delete-btn{ background:#e53935; }
.delete-btn:hover{ background:#ef5350; }

/* FILTER & SEARCH */
.filter-search{
display:flex;
gap:10px;
flex-wrap:wrap;
margin-bottom:20px;
}

.filter-search select, .filter-search input{
flex:1;
padding:10px;
border-radius:6px;
border:none;
background: rgba(255,255,255,0.15);
color:white;
outline:none;
}

.filter-search input::placeholder{ color:#c8e6c9; }
.filter-search input[type="submit"]{ flex:none; cursor:pointer; }

</style>
</head>
<body>

<header>
<div class="header-title">🌱 Season Plant Management</div>
<a class="back-btn" href="admin_dashboard.php">⬅ Back to Dashboard</a>
</header>

<div class="container">

<?php if($msg != ""){ echo "<p class='msg'>$msg</p>"; } ?>

<!-- ADD PLANT FORM -->
<form method="POST" enctype="multipart/form-data">
<h3>Add New Season Plant</h3>
<label>Plant Name</label>
<input type="text" name="plant_name" placeholder="Enter plant name" required>

<label>Season</label>
<select name="season" required>
<option value="Summer">Summer</option>
<option value="Winter">Winter</option>
<option value="Rainy">Rainy</option>
<option value="All Season">All Season</option>
</select>

<label>Description</label>
<textarea name="description" rows="4" placeholder="Enter description" required></textarea>

<label>Upload Image</label>
<input type="file" name="image" accept="image/*" onchange="previewImage(event)" required>
<img id="preview">

<input type="submit" name="add_plant" value="Add Plant">
</form>

<!-- SEARCH & FILTER -->
<form method="GET" class="filter-search">
<select name="season_filter">
<option value="">All Seasons</option>
<option value="Summer">Summer</option>
<option value="Winter">Winter</option>
<option value="Rainy">Rainy</option>
<option value="All Season">All Season</option>
</select>

<input type="text" name="search_name" placeholder="Search by plant name" value="<?php echo $searchName; ?>">

<input type="submit" value="Filter">
</form>

<h3>Existing Season Plants</h3>

<table>
<tr>
<th>ID</th>
<th>Image</th>
<th>Plant Name</th>
<th>Season</th>
<th>Description</th>
<th>Actions</th>
</tr>

<?php
if(mysqli_num_rows($plants_result) > 0){
while($row = mysqli_fetch_assoc($plants_result)){
echo "<tr>
<td>{$row['id']}</td>
<td><img src='images/{$row['image']}'></td>
<td>{$row['plant_name']}</td>
<td>{$row['season']}</td>
<td>{$row['description']}</td>
<td>
<a class='edit-btn' href='admin_season_plants.php?edit_id={$row['id']}'>Edit</a>
<a class='delete-btn' href='admin_season_plants.php?delete={$row['id']}' onclick='return confirm(\"Are you sure?\");'>Delete</a>
</td>
</tr>";
}
}else{
echo "<tr><td colspan='6'>No plants found.</td></tr>";
}
?>
</table>

</div>

<script>
function previewImage(event){
var reader = new FileReader();
reader.onload = function(){
var output = document.getElementById('preview');
output.src = reader.result;
output.style.display = 'block';
};
reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>
