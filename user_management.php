<?php

$conn = mysqli_connect("localhost","root","","greengrow");

if(!$conn){
    die("Connection Failed");
}

/* ADD USER */
if(isset($_POST['add'])){
    $username=$_POST['username'];
    $mobile=$_POST['mobile'];
    $password=password_hash($_POST['password'],PASSWORD_DEFAULT);

    mysqli_query($conn,"INSERT INTO users(username,mobile,password)
    VALUES('$username','$mobile','$password')");
}

/* DELETE USER */
if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    mysqli_query($conn,"DELETE FROM users WHERE id='$id'");
}

/* UPDATE USER */
if(isset($_POST['update'])){
    $id=$_POST['id'];
    $username=$_POST['username'];
    $mobile=$_POST['mobile'];

    mysqli_query($conn,"UPDATE users 
    SET username='$username',mobile='$mobile'
    WHERE id='$id'");
}

/* SEARCH */
$search="";
if(isset($_GET['search'])){
    $search=$_GET['search'];
    $query="SELECT * FROM users WHERE username LIKE '%$search%'";
}else{
    $query="SELECT * FROM users";
}

$result=mysqli_query($conn,$query);
$count=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
?>

<!DOCTYPE html>
<html>
<head>
<title>User Management - GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* RESET */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}

/* BODY */
body{
background: linear-gradient(135deg,#0f2f1f,#1b5e20,#2e7d32);
color:#e8f5e9;
min-height:100vh;
padding-bottom:30px;
}

/* HEADER */
.header{
background: rgba(0,50,0,0.9);
backdrop-filter: blur(12px);
padding:15px 30px;
display:flex;
justify-content:space-between;
align-items:center;
border-radius:10px;
margin:15px;
box-shadow:0 4px 12px rgba(0,0,0,0.3);
}

.title{
font-size:24px;
font-weight:bold;
color:#a5ffb2;
}

.back-btn{
background:#2e7d32;
color:white;
padding:10px 18px;
text-decoration:none;
border-radius:6px;
font-weight:bold;
transition:0.3s;
}

.back-btn:hover{
background:#66bb6a;
}

/* CONTAINER */
.container{
width:95%;
max-width:1200px;
margin:20px auto;
}

/* COUNTER */
.counter{
margin-bottom:15px;
font-size:18px;
color:#00ffae;
}

/* SEARCH */
.search{
margin-bottom:20px;
display:flex;
gap:10px;
}

.search input{
flex:1;
padding:10px;
border:none;
border-radius:6px;
background: rgba(255,255,255,0.15);
color:white;
outline:none;
}

.search input::placeholder{
color:#c8e6c9;
}

.search button{
padding:10px 20px;
background:#2e7d32;
color:white;
border:none;
border-radius:6px;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

.search button:hover{
background:#66bb6a;
}

/* TABLE */
.table-box{
background: rgba(255,255,255,0.08);
backdrop-filter: blur(12px);
padding:20px;
border-radius:12px;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 6px 20px rgba(0,0,0,0.4);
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
color:white;
}

tr:nth-child(even){
background: rgba(0,50,0,0.8);
}

tr:nth-child(odd){
background: rgba(0,50,0,0.6);
}

.edit{
color:#ffd740;
text-decoration:none;
font-weight:bold;
transition:0.3s;
}

.edit:hover{
color:#fff176;
}

.delete{
color:#ff5252;
text-decoration:none;
font-weight:bold;
transition:0.3s;
}

.delete:hover{
color:#ff8a80;
}

/* FORM BOX */
.form-box{
background: rgba(255,255,255,0.08);
backdrop-filter: blur(12px);
padding:20px;
border-radius:12px;
margin-bottom:20px;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 6px 20px rgba(0,0,0,0.4);
}

.form-box input{
width:100%;
padding:10px;
margin:10px 0;
border:none;
border-radius:6px;
background: rgba(255,255,255,0.15);
color:white;
outline:none;
}

.form-box input::placeholder{
color:#c8e6c9;
}

.form-box button{
background:#2e7d32;
color:white;
padding:12px;
border:none;
width:100%;
border-radius:6px;
cursor:pointer;
font-weight:bold;
transition:0.3s;
}

.form-box button:hover{
background:#66bb6a;
}
</style>
</head>
<body>

<div class="header">
<div class="title">🌿 GreenGrow User Management</div>
<a class="back-btn" href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

<div class="container">

<div class="counter">Total Users: <?php echo $count; ?></div>

<!-- SEARCH -->
<form class="search" method="GET">
<input type="text" name="search" placeholder="Search Username" value="<?php echo $search; ?>">
<button>Search</button>
</form>

<!-- TABLE -->
<div class="table-box">
<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Mobile</th>
<th>Password</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['mobile']; ?></td>
<td>********</td>
<td>
<a class="edit" href="?edit=<?php echo $row['id']; ?>">Edit</a> | 
<a class="delete" href="?delete=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

</div>
</body>
</html>
