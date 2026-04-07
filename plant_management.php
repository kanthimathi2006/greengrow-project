<?php
$conn = mysqli_connect("localhost","root","","greengrow");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

/* SEARCH */
$search = "";
$where = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $where = "WHERE name LIKE '%$search%'";
}

/* ADD PLANT */
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'],"images/".$image);

    mysqli_query($conn,"INSERT INTO plants(name,price,category,image,stock)
    VALUES('$name','$price','$category','$image','$stock')");
}

/* DELETE */
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM plants WHERE id=".$_GET['delete']);
}

/* UPDATE */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    mysqli_query($conn,"UPDATE plants SET 
    stock='$stock',
    price='$price'
    WHERE id='$id'");
}

/* OFFER FIXED */
if(isset($_POST['set_offer'])){

    $plant_id = $_POST['plant_id'];

    $offer_name  = isset($_POST['offer_name']) ? $_POST['offer_name'] : '';
    $offer_price = isset($_POST['offer_price']) ? $_POST['offer_price'] : 0;
    $start       = isset($_POST['start']) ? $_POST['start'] : NULL;
    $end         = isset($_POST['end']) ? $_POST['end'] : NULL;

    mysqli_query($conn,"UPDATE plants SET 
    offer_price='$offer_price',
    offer_name='$offer_name',
    offer_start='$start',
    offer_end='$end'
    WHERE id='$plant_id'");
}

$result = mysqli_query($conn,"SELECT * FROM plants $where");
?>

<!DOCTYPE html>
<html>
<head>
<title>Plant Management - GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}

body{
background: linear-gradient(135deg,#0f2f1f,#1b5e20,#2e7d32);
color:#e8f5e9;
min-height:100vh;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 30px;
background: rgba(0,50,0,0.9);
border-radius:10px;
margin:15px;
}

.search{
display:flex;
gap:5px;
}

.search input{
padding:6px 10px;
border-radius:6px;
border:none;
background: rgba(255,255,255,0.15);
color:white;
}

.search button{
padding:6px 12px;
background:#2e7d32;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

.header a{
color:#a5ffb2;
text-decoration:none;
font-weight:bold;
}

.container{
width:95%;
max-width:1200px;
margin:20px auto;
}

.flex{
display:flex;
gap:20px;
flex-wrap:wrap;
}

.box{
background: rgba(255,255,255,0.08);
padding:15px;
border-radius:12px;
flex:1;
min-width:250px;
}

input, button{
width:100%;
padding:10px;
margin:5px 0;
border:none;
border-radius:6px;
}

input{
background: rgba(255,255,255,0.15);
color:white;
}

button{
background:#2e7d32;
color:white;
font-weight:bold;
cursor:pointer;
}

table{
width:100%;
margin-top:20px;
border-collapse:collapse;
border-radius:10px;
overflow:hidden;
}

th, td{
padding:12px;
text-align:center;
}

th{
background:#2e7d32;
}

tr:nth-child(even){
background: rgba(0,50,0,0.8);
}

tr:nth-child(odd){
background: rgba(0,50,0,0.6);
}

img{
width:50px;
height:50px;
border-radius:6px;
}

.btn{
padding:5px 10px;
border-radius:6px;
color:white;
text-decoration:none;
}

.delete{
background:#d32f2f;
}

.offer{
color:yellow;
font-weight:bold;
}
</style>
</head>

<body>

<div class="header">
<h2>🌱 Plant Management</h2>

<form class="search" method="GET">
<input type="text" name="search" placeholder="Search..." value="<?php echo $search; ?>">
<button>🔍</button>
</form>

<a href="admin_dashboard.php">⬅ Back</a>
</div>

<div class="container">

<div class="flex">

<!-- ADD -->
<div class="box">
<h4>Add Plant</h4>
<form method="POST" enctype="multipart/form-data">
<input type="text" name="name" placeholder="Name" required>
<input type="number" name="price" placeholder="Price" required>
<input type="text" name="category" placeholder="Category" required>
<input type="number" name="stock" placeholder="Stock" required>
<input type="file" name="image" required>
<button name="add">Add</button>
</form>
</div>

<!-- OFFER -->
<div class="box">
<h4>Set Offer</h4>
<form method="POST">
<input type="number" name="plant_id" placeholder="Plant ID" required>
<input type="text" name="offer_name" placeholder="Festival" required>
<input type="number" name="offer_price" placeholder="Offer Price">
<input type="date" name="start">
<input type="date" name="end">
<button name="set_offer">Apply</button>
</form>
</div>

</div>

<table>
<tr>
<th>ID</th>
<th>Img</th>
<th>Name</th>
<th>Price</th>
<th>Stock</th>
<th>Offer</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><img src="images/<?php echo $row['image']; ?>"></td>
<td><?php echo $row['name']; ?></td>

<td>
₹<?php echo $row['price']; ?><br>
<?php if(!empty($row['offer_price'])){ ?>
<span class="offer">₹<?php echo $row['offer_price']; ?></span>
<?php } ?>
</td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<input type="number" name="stock" value="<?php echo $row['stock']; ?>">
<input type="number" name="price" value="<?php echo $row['price']; ?>">
<button name="update">✔</button>
</form>
</td>

<td>
<?php echo (!empty($row['offer_name'])) ? $row['offer_name'] : "-"; ?>
</td>

<td>
<a class="btn delete" href="?delete=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>
