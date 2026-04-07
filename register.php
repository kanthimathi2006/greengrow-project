<?php
// DB CONNECTION
$conn = mysqli_connect("localhost","root","","greengrow");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$msg="";

// REGISTER LOGIC
if(isset($_POST['register'])){

    $name = trim($_POST['username']);
    $address = trim($_POST['address']);
    $mobile = trim($_POST['mobile']);
    $pass = trim($_POST['password']);

    if($name=="" || $address=="" || $mobile=="" || $pass==""){
        $msg="All fields are required!";
    }
    else{

        $check = "SELECT * FROM users WHERE username='$name'";
        $result = mysqli_query($conn,$check);

        if(mysqli_num_rows($result)>0){
            $msg="Username already exists!";
        }
        else{

            $password = password_hash($pass,PASSWORD_DEFAULT);

            $sql="INSERT INTO users(username,address,mobile,password)
                  VALUES('$name','$address','$mobile','$password')";

            if(mysqli_query($conn,$sql)){
                $msg="Registered Successfully. Please login.";
            }
            else{
                $msg="Error: ".mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* RESET */
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

/* BODY - SAME AS INDEX */
body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f2f1f,#1b5e20,#2e7d32);
color:#e8f5e9;
}

/* CONTAINER */
.container{
width:380px;
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
padding:30px;
border-radius:15px;
border:1px solid rgba(255,255,255,0.1);
box-shadow:0 10px 30px rgba(0,0,0,0.5);
animation:fadeIn 1s ease-in-out;
}

/* ANIMATION */
@keyframes fadeIn{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

/* TITLE */
.container h2{
text-align:center;
margin-bottom:20px;
color:#a5ffb2;
}

/* INPUT */
.container input,
.container textarea{
width:100%;
padding:12px;
margin:10px 0;
border:none;
border-radius:6px;
outline:none;
background:rgba(255,255,255,0.15);
color:white;
}

/* TEXTAREA */
.container textarea{
resize:none;
height:70px;
}

/* PLACEHOLDER */
.container input::placeholder,
.container textarea::placeholder{
color:#c8e6c9;
}

/* FOCUS */
.container input:focus,
.container textarea:focus{
border:1px solid #66bb6a;
background:rgba(255,255,255,0.25);
}

/* PASSWORD BOX */
.password-box{
position:relative;
}

.password-box span{
position:absolute;
right:12px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
}

/* BUTTON */
.btn{
width:100%;
padding:12px;
background:#2e7d32;
border:none;
color:white;
font-size:16px;
border-radius:6px;
cursor:pointer;
transition:0.3s;
}

.btn:hover{
background:#66bb6a;
}

/* MESSAGE */
.msg{
text-align:center;
margin-bottom:10px;
color:#00ffae;
}

/* LINK */
.link{
text-align:center;
margin-top:15px;
}

.link a{
color:#a5ffb2;
text-decoration:none;
}

.link a:hover{
text-decoration:underline;
}

</style>

<script>
function togglePassword(){
var pass=document.getElementById("password");

if(pass.type==="password"){
pass.type="text";
}else{
pass.type="password";
}
}
</script>

</head>

<body>

<div class="container">

<h2>🌱 Create Account</h2>

<?php if($msg!=""){ ?>
<div class="msg"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST" autocomplete="off">

<input type="text" name="username" placeholder="Username" required>

<textarea name="address" placeholder="Address" required></textarea>

<input type="text" name="mobile" placeholder="Mobile Number" required>

<div class="password-box">
<input type="password" id="password" name="password" placeholder="Password" required>
<span onclick="togglePassword()">👁️</span>
</div>

<button type="submit" name="register" class="btn">Register</button>

</form>

<div class="link">
Already have account? <a href="login.php">Login here</a>
</div>

</div>

</body>
</html>
