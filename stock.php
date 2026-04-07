<?php
// stock.php
$conn = mysqli_connect("localhost","root","","greengrow");
if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

/* ADD PLANT */
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"images/".$image);

    mysqli_query($conn,"INSERT INTO plants(name,price,category,image,stock)
    VALUES('$name','$price','$category','$image','$stock')");
}

/* DELETE PLANT */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM plants WHERE id=$id");
    header("Location: stock.php");
}

/* UPDATE STOCK */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $stock = $_POST['stock'];

    mysqli_query($conn,"UPDATE plants SET stock='$stock' WHERE id='$id'");
    header("Location: stock.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Plant Stock Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

/* BODY */
body{
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                url('images/stock_bg.jpg') no-repeat center/cover;
    color:white;
}

/* HEADER */
.header{
    background:#1b5e20;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.title{
    font-size:24px;
    color:#a5ffb2;
}

.back-btn{
    background:#00c853;
    color:white;
    padding:10px 18px;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
}

.back-btn:hover{
    background:#00a844;
}

/* CONTAINER */
.container{
    width:90%;
    margin:30px auto;
}

/* FORM BOX */
.form-box{
    background:rgba(0,50,0,0.9);
    padding:20px;
    border-radius:10px;
    margin-bottom:30px;
}

.form-box input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:5px;
}

.form-box button{
    width:100%;
    padding:12px;
    background:#00c853;
    border:none;
    color:white;
    font-size:16px;
    border-radius:5px;
    cursor:pointer;
}

.form-box button:hover{
    background:#00e676;
}

/* TABLE BOX */
.table-box{
    background:rgba(0,50,0,0.9);
    padding:20px;
    border-radius:10px;
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:12px;
    text-align:center;
}

th{
    background:#2e7d32;
}

tr:nth-child(even){
    background:#1b5e20;
}

img{
    width:60px;
    height:60px;
    border-radius:8px;
    object-fit:cover;
}

/* STATUS COLORS */
.low{
    color:yellow;
    font-weight:bold;
}

.out{
    color:red;
    font-weight:bold;
}

.available{
    color:#00ff00;
    font-weight:bold;
}

.edit{
    color:#00e5ff;
    text-decoration:none;
    font-weight:bold;
}

.delete{
    color:red;
    text-decoration:none;
    font-weight:bold;
}

</style>
</head>

<body>

<div class="header">
    <div class="title">🌱 Plant Stock Management</div>
    <a class="back-btn" href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

<div class="container">

<!-- ADD PLANT -->
<div class="form-box">
<h2>Add New Plant</h2>
<form method="POST" enctype="multipart/form-data">
<input type="text" name="name" placeholder="Plant Name" required>
<input type="number" name="price" placeholder="Price" required>
<input type="text" name="category" placeholder="Category" required>
<input type="number" name="stock" placeholder="Stock Quantity" required>
<input type="file" name="image" required>
<button name="add">Add Plant</button>
</form>
</div>

<!-- EDIT STOCK -->
<?php
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $result = mysqli_query($conn,"SELECT * FROM plants WHERE id='$id'");
    $row = mysqli_fetch_assoc($result);
?>
<div class="form-box">
<h2>Edit Stock</h2>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<input type="number" name="stock" value="<?php echo $row['stock']; ?>" required>
<button name="update">Update Stock</button>
</form>
</div>
<?php } ?>

<!-- VIEW PLANTS -->
<div class="table-box">
<h2>All Plants</h2>
<table>
<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Category</th>
<th>Stock</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$result=mysqli_query($conn,"SELECT * FROM plants");
while($row=mysqli_fetch_assoc($result)){
    $stock = $row['stock'];
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><img src="images/<?php echo $row['image']; ?>"></td>
<td><?php echo $row['name']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $stock; ?></td>
<td>
<?php
if($stock == 0){
    echo "<span class='out'>Not Available</span>";
}elseif($stock < 10){
    echo "<span class='low'>Low Stock</span>";
}else{
    echo "<span class='available'>Available</span>";
}
?>
</td>
<td>
<a class="edit" href="?edit=<?php echo $row['id']; ?>">Edit</a> |
<a class="delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>
</div>

</div>
</body>
</html>
