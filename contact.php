<!DOCTYPE html>
<html>
<head>
<title>Contact Us - GreenGrow</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* RESET & BODY */
body{
    font-family: 'Segoe UI', sans-serif;
    margin:0;
    padding:0;
    background: linear-gradient(rgba(0,40,0,0.85), rgba(0,60,0,0.85)),
    url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6') center/cover no-repeat;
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
    box-shadow:0 4px 6px rgba(0,0,0,0.3);
    z-index:1000;
}

.logo{
    font-size:26px;
    font-weight:bold;
    color:#9cffb0;
}

.nav-links a{
    color:#c8facc;
    margin-left:25px;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
}

.nav-links a:hover{
    color:#00e676;
}

/* MAIN CONTAINER */
.main{
    margin-top:100px;
    padding:40px 30px;
    max-width:650px;
    margin-left:auto;
    margin-right:auto;
    background:rgba(0,50,0,0.95);
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.4);
}

/* HEADINGS */
h1{
    text-align:center;
    font-size:32px;
    color:#9cffb0;
    margin-bottom:25px;
    letter-spacing:1px;
}

/* INPUTS & BUTTONS */
input, textarea{
    width:100%;
    padding:12px;
    margin-top:12px;
    border:none;
    border-radius:6px;
    font-size:15px;
    background:#1b3d1b;
    color:#e8f5e9;
}

input:focus, textarea:focus{
    outline:none;
    box-shadow:0 0 5px #00c853;
}

button{
    margin-top:20px;
    padding:14px;
    background:#00c853;
    border:none;
    color:white;
    font-size:16px;
    font-weight:bold;
    border-radius:6px;
    cursor:pointer;
    width:100%;
    transition:0.3s;
}

button:hover{
    background:#00e676;
}

/* CONTACT INFO */
.contact-info{
    margin-top:30px;
    font-size:16px;
    line-height:1.8;
}

.contact-info p{
    margin-bottom:12px;
}

.contact-info b{
    color:#a5ffb2;
}

/* RESPONSIVE */
@media(max-width:600px){
    .navbar{flex-direction:column; gap:10px; padding:15px;}
    .nav-links a{margin-left:0; margin-right:15px;}
    h1{font-size:28px;}
    .main{padding:30px 20px;}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🌱 GreenGrow</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="view_plants.php">View Plants</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <h1>Contact Us 🌿</h1>

    <!-- CONTACT DETAILS -->
    <div class="contact-info">
        <p><b>Nursery Location:</b> Tamil Nadu, India</p>
        <p><b>Email:</b> <a href="mailto:greengrow@gmail.com" style="color:#00e676; text-decoration:none;">greengrow@gmail.com</a></p>
        <p><b>Phone:</b> <a href="tel:+919876543210" style="color:#00e676; text-decoration:none;">+91 9876543210</a></p>
    </div>

    <!-- CONTACT FORM -->
    <form method="POST" action="send_message.php">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</div>

</body>
</html>
