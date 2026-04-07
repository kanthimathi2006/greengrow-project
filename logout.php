<?php
session_start();

/* CHECK USER OR ADMIN */
$type="user";
if(isset($_SESSION['admin'])){
    $type="admin";
}

/* DESTROY SESSION */
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
<title>Logging Out - GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* BODY */
body{
    font-family:Segoe UI;
    background:linear-gradient(rgba(0,40,0,0.8), rgba(0,60,0,0.8)),
    url('images/index.avif') no-repeat center/cover;
    color:#e8f5e9;
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* BOX */
.box{
    background: rgba(0,50,0,0.95);
    padding:40px 50px;
    border-radius:12px;
    text-align:center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.5);
    width:90%;
    max-width:400px;
}

/* TITLE */
h1{
    color:#9cffb0;
    font-size:28px;
    margin-bottom:15px;
}

/* TEXT */
p{
    font-size:16px;
    color:#c8e6c9;
}

/* LOADER */
.loader{
    margin-top:25px;
    border:6px solid rgba(27,94,32,0.5);
    border-top:6px solid #00c853;
    border-radius:50%;
    width:50px;
    height:50px;
    animation:spin 1s linear infinite;
    margin-left:auto;
    margin-right:auto;
}

@keyframes spin{
    0%{transform:rotate(0deg);}
    100%{transform:rotate(360deg);}
}

/* RESPONSIVE */
@media(max-width:480px){
    .box{
        padding:25px 20px;
    }
    h1{
        font-size:24px;
    }
    p{
        font-size:14px;
    }
    .loader{
        width:40px;
        height:40px;
        border-width:5px;
    }
}
</style>
</head>
<body>

<div class="box">
<h1>🌱 Logging Out...</h1>
<p>You are being logged out. Please wait...</p>
<div class="loader"></div>
</div>

<script>
/* REDIRECT AFTER 2 SECONDS */
setTimeout(function(){
    var type="<?php echo $type; ?>";
    if(type=="admin"){
        window.location="admin_login.php";
    }else{
        window.location="login.php";
    }
},2000);
</script>

</body>
</html>
