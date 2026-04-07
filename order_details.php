<?php
include "db.php";

$order_id = $_GET['id'];

$query = "
SELECT order_items.*, plants.name
FROM order_items
JOIN plants ON order_items.plant_id = plants.id
WHERE order_items.order_id='$order_id'
";

$result = mysqli_query($conn,$query);
?>

<h2>Order Details</h2>

<table border="1">

<tr>
<th>Plant</th>
<th>Quantity</th>
<th>Price</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['price']; ?></td>
</tr>

<?php } ?>

</table>