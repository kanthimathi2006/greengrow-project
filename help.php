<?php
// help.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GreenGrow Nursery - Help</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

/* BODY BACKGROUND */
body {
    background: linear-gradient(rgba(0,20,0,0.85), rgba(0,40,0,0.85)),
                url('images/index.avif') no-repeat center/cover;
    color: #e8f5e9;
    min-height: 100vh;
}

/* TOP NAVBAR */
.navbar {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 40px;
    background: #1b5e20;
    position: fixed;
    top: 0;
    z-index: 1000;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: #9cffb0;
}

.nav-links a {
    margin-left: 20px;
    text-decoration: none;
    color: #fff;
    font-weight: 500;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #00ff99;
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    top: 70px;
    left: 0;
    width: 220px;
    height: 100%;
    background: rgba(0,50,0,0.95);
    padding: 20px;
    box-shadow: 3px 0 8px rgba(0,0,0,0.4);
}

.sidebar h3 {
    margin-bottom: 15px;
    color: #a5ffb2;
    border-bottom: 1px solid #00e676;
    padding-bottom: 5px;
}

.sidebar a {
    display: block;
    margin: 12px 0;
    text-decoration: none;
    color: #e8f5e9;
    padding: 10px;
    border-radius: 5px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #2e7d32;
    color: #fff;
}

/* MAIN CONTENT */
.main {
    margin-left: 240px;
    padding: 120px 40px 60px 40px;
}

/* HERO SECTION */
.hero {
    max-width: 700px;
    margin-bottom: 50px;
}

.hero h1 {
    font-size: 48px;
    margin-bottom: 20px;
    color: #9cffb0;
}

.hero p {
    font-size: 18px;
    margin-bottom: 30px;
    color: #d0ffd6;
    line-height: 1.6;
}

/* FAQ SECTION */
.faq-section {
    margin-top: 40px;
}

.faq {
    background: rgba(0,60,0,0.85);
    margin-bottom: 20px;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    transition: 0.3s;
}

.faq:hover {
    background: rgba(0,80,0,0.9);
}

.faq h3 {
    color: #a5ffb2;
    margin-bottom: 10px;
}

.faq p {
    color: #d0ffd6;
    font-size: 15px;
    line-height: 1.5;
}

/* BUTTONS */
.btn {
    padding: 12px 25px;
    background: #00c853;
    border: none;
    color: #fff;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 25px;
    display: inline-block;
}

.btn:hover {
    background: #00e676;
}

/* FOOTER */
.footer {
    margin-top: 50px;
    text-align: center;
    color: #ccc;
    font-size: 14px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .sidebar {
        width: 180px;
    }
    .main {
        margin-left: 190px;
        padding: 100px 20px 40px 20px;
    }
    .hero h1 {
        font-size: 32px;
    }
}

@media(max-width:480px){
    .sidebar {
        display: none;
    }
    .main {
        margin-left: 20px;
        padding: 100px 10px 30px 10px;
    }
}
</style>
</head>

<body>

<!-- TOP NAVBAR -->
<div class="navbar">
    <div class="logo">🌱 GreenGrow</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="view_plants.php">View Plants</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>User Panel</h3>
    <a href="login.php">🔐 User Login</a>
    <a href="register.php">📝 Register</a>

    <h3>Admin Panel</h3>
    <a href="admin_login.php">⚙️ Admin Login</a>

    <h3>Support</h3>
    <a href="help.php">❓ Help</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <!-- HERO SECTION -->
    <div class="hero">
        <h1>Help & FAQs 🌿</h1>
        <p>
            Find answers to common questions, tips for using our platform, and guidance on plant care and nursery services.
        </p>
    </div>

    <!-- FAQ SECTION -->
    <div class="faq-section">

        <div class="faq">
            <h3>1. How do I register as a user?</h3>
            <p>Click on "Register" in the sidebar or top navigation, fill in your details, and submit. Once registered, you can login to explore and book plants.</p>
        </div>

        <div class="faq">
            <h3>2. How can I view available plants?</h3>
            <p>Go to "View Plants" from the top navigation. You can filter by category or search by name to find plants available in the nursery.</p>
        </div>

        <div class="faq">
            <h3>3. How do I book or order plants?</h3>
            <p>After logging in, select the plant and click "Book Now" or "Add to Cart". Follow the checkout steps to complete your order.</p>
        </div>

        <div class="faq">
            <h3>4. How can I contact GreenGrow for support?</h3>
            <p>Use the "Contact" link in the top navigation or sidebar to send your queries. Our team will respond promptly.</p>
        </div>

        <div class="faq">
            <h3>5. Where can I find gardening tips?</h3>
            <p>Our Help section and plant detail pages provide care tips, seasonal guidance, and best practices for maintaining healthy plants.</p>
        </div>

        <div class="faq">
            <h3>6. How do I track my orders?</h3>
            <p>Log in and visit "My Orders" to view your booking history, payment status, and delivery information.</p>
        </div>

    </div>

    <button class="btn" onclick="window.location.href='index.php'">Back to Home</button>

    <div class="footer">
        © <?php echo date("Y"); ?> GreenGrow Nursery | All Rights Reserved
    </div>

</div>

</body>
</html>
