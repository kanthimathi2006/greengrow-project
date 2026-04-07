<?php
session_start();
include "db.php";

if(isset($_GET['cancel'])){
    $id=intval($_GET['cancel']);
    mysqli_query($conn,"UPDATE orders SET status='Cancelled' WHERE id='$id'");
    header("Location:admin_orders.php");
    exit;
}

$orders=mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Orders | GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* BODY */
body{
    font-family:'Segoe UI',sans-serif;
    margin:0;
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
    padding:8px 14px;
    border-radius:5px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.back-btn:hover{
    background:#66bb6a;
}

/* CONTAINER */
.container{
    padding:25px;
    max-width:1200px;
    margin:auto;
}

/* TITLE */
h2{
    text-align:center;
    margin-bottom:20px;
    color:#a5ffb2;
}

/* TABLE */
table{
    border-collapse:collapse;
    width:100%;
    background: rgba(0,50,0,0.85);
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 6px 20px rgba(0,0,0,0.4);
}

th, td{
    padding:12px;
    border-bottom:1px solid rgba(255,255,255,0.2);
    text-align:center;
    font-size:14px;
    color:#e8f5e9;
}

th{
    background:#2e7d32;
}

/* ROW COLORS */
tr:nth-child(even){background: rgba(0,50,0,0.8);}
tr:nth-child(odd){background: rgba(0,50,0,0.6);}

/* STATUS SPANS */
.status-booked{color:#00e676;font-weight:bold;}
.status-cancelled{color:#ff5252;font-weight:bold;}
.status-returned{color:#ffc107;font-weight:bold;}

/* CANCEL BUTTON */
.cancel-btn{
    color:white;
    background:#d32f2f;
    padding:5px 10px;
    border-radius:5px;
    text-decoration:none;
    transition:0.3s;
}

.cancel-btn:hover{
    background:#ff5252;
}

/* TABLE SCROLL */
table{
    display:block;
    overflow-x:auto;
    white-space:nowrap;
}
</style>
</head>

<body>

<div class="header">
    <div>📦 Admin Order Management</div>
    <a class="back-btn" href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

<div class="container">

<h2>All Orders</h2>

<table>
<tr>
<th>ID</th>
<th>User</th>
<th>Plant Name</th>
<th>Quantity</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
<th>Return</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($orders)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['plant_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>₹<?php echo $row['total']; ?></td>
<td>
<?php echo ($row['payment_method']=="Cash on Delivery")?"Cash on Delivery":"Paid Online"; ?>
</td>
<td>
<?php 
if($row['status']=="Booked"){ 
    echo "<span class='status-booked'>Booked</span>";
}else{
    echo "<span class='status-cancelled'>Cancelled</span>";
}
?>
</td>
<td>
<?php 
if($row['return_status']=="Returned"){ 
    echo "<span class='status-returned'>Returned</span>";
}else{
    echo "Not Returned";
}
?>
</td>
<td><?php echo $row['order_date']; ?></td>
<td>
<?php if($row['status']=="Booked"){ ?>
<a class="cancel-btn" href="admin_orders.php?cancel=<?php echo $row['id']; ?>" onclick="return confirm('Cancel this order?')">Cancel</a>
<?php } else { echo "Cancelled"; } ?>
</td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>
