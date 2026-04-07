<?php
session_start();

$conn = mysqli_connect("localhost","root","","greengrow");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn,$_GET['search']) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn,$_GET['category']) : '';

$sql = "SELECT * FROM plants WHERE 1";

if($search!=''){
    $sql .= " AND name LIKE '%$search%'";
}

if($category!='' && $category!='All'){
    $sql .= " AND category='$category'";
}

$result = mysqli_query($conn,$sql);

$cat_res = mysqli_query($conn,"SELECT DISTINCT category FROM plants");

$categories=[];

while($c=mysqli_fetch_assoc($cat_res)){
    $categories[]=$c['category'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Plants - GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* BODY */
body{
    font-family:'Segoe UI',sans-serif;
    margin:0;
    background: linear-gradient(rgba(0,30,0,0.9), rgba(0,50,0,0.9)),
    url('images/index.avif') center/cover no-repeat;
    color:#e8f5e9;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 40px;
    background:#1b5e20;
    position:fixed;
    width:100%;
    top:0;
    box-shadow:0 3px 6px rgba(0,0,0,0.4);
    z-index:100;
}

.logo{
    font-size:24px;
    font-weight:bold;
    color:#9cffb0;
}

.nav-links a{
    color:white;
    margin-left:20px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.nav-links a:hover{
    color:#00ff99;
}

/* MAIN CONTENT */
.main{
    margin-top:90px;
    padding:40px;
}

/* TITLE */
h1{
    text-align:center;
    color:#9cffb0;
    margin-bottom:30px;
}

/* SEARCH & FILTER */
.search-filter{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    justify-content:center;
    margin-bottom:30px;
}

.search-filter input,
.search-filter select,
.search-filter button{
    padding:10px;
    border-radius:5px;
    border:none;
    font-size:14px;
}

.search-filter button{
    background:#00c853;
    color:white;
    cursor:pointer;
    transition:0.3s;
}

.search-filter button:hover{
    background:#00e676;
}

/* PLANT GRID */
.plant-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:20px;
}

/* PLANT CARD */
.plant-card{
    background:rgba(0,50,0,0.95);
    padding:20px;
    border-radius:12px;
    text-align:center;
    position:relative;
    transition: transform 0.3s, box-shadow 0.3s;
}

.plant-card:hover{
    transform:translateY(-5px);
    box-shadow:0 8px 20px rgba(0,0,0,0.5);
}

.plant-card img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:8px;
    margin-bottom:10px;
}

/* PRICES */
.price-old{
    text-decoration:line-through;
    color:#ff8080;
    font-size:14px;
}

.price-new{
    color:#00ff99;
    font-size:18px;
    font-weight:bold;
    margin:5px 0;
}

/* BADGES */
.badge{
    position:absolute;
    top:10px;
    left:10px;
    background:#d32f2f;
    padding:5px 10px;
    border-radius:5px;
    font-size:12px;
    font-weight:bold;
    color:white;
}

/* TIMER */
.timer{
    font-size:12px;
    color:#ffd700;
    margin-top:5px;
}

/* STATUS */
.status{
    color:#9cffb0;
    margin-top:10px;
    font-size:14px;
}

/* STOCK */
.stock{
    margin-top:5px;
    font-size:14px;
    color:#00ff99;
}

/* RESPONSIVE */
@media(max-width:600px){
    .search-filter{
        flex-direction:column;
        align-items:center;
    }
}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">🌱 GreenGrow</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="view_plants.php">View Plants</a>
    </div>
</div>

<div class="main">
<h1>Available Plants 🌿</h1>

<form method="GET" class="search-filter">
    <input type="text" name="search" placeholder="Search plants" value="<?php echo $search;?>">
    <select name="category">
        <option value="All">All Categories</option>
        <?php
        foreach($categories as $cat){
            $sel=($category==$cat)?"selected":"";
            echo "<option value='$cat' $sel>$cat</option>";
        }
        ?>
    </select>
    <button>Filter</button>
</form>

<div class="plant-grid">
<?php
while($row=mysqli_fetch_assoc($result)){
    $plant_id=$row['id'];

    /* OFFER QUERY */
    $offer=mysqli_query($conn,"
        SELECT * FROM offers 
        WHERE plant_id='$plant_id'
        AND start_date <= NOW()
        AND end_date >= NOW()
        LIMIT 1
    ");

    $discount=0;
    $badge="";
    $timer="";

    if(mysqli_num_rows($offer)>0){
        $data=mysqli_fetch_assoc($offer);
        $discount=$data['discount_percent'];
        $type=$data['offer_type'];
        if($type=="today") $badge="⭐ Today's Offer";
        if($type=="festival") $badge="🎁 ".$data['festival_name'];
        if($type=="limited") $badge="🔥 Limited Offer";
        $timer=strtotime($data['end_date'])-time();
    }

    $price=$row['price'];
    $final_price=$price;
    if($discount>0){
        $final_price=$price - ($price*$discount/100);
    }

    echo "<div class='plant-card'>";
    if($discount>0){
        echo "<div class='badge'>$badge</div>";
    }
    if(!empty($row['image'])){
        echo "<img src='images/".$row['image']."'>";
    }
    echo "<h3>".$row['name']."</h3>";
    echo "<p>".$row['category']."</p>";
    if($discount>0){
        echo "<p class='price-old'>₹$price</p>";
        echo "<p class='price-new'>₹$final_price ($discount% OFF)</p>";
    }else{
        echo "<p>₹$price</p>";
    }
    if($timer>0){
        echo "<div class='timer'>Ends in ".floor($timer/3600)." hrs</div>";
    }
    echo "<p class='status'>🌿 Available in Nursery</p>";
    echo "<p class='stock'>Stock: ".$row['stock']."</p>";
    echo "</div>";
}
?>
</div>
</div>

</body>
</html>
