<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- Sidebar -->
<div class="sidebar">
    <h3>VENERA</h3>

    <a href="dashboard.php" class="<?= $currentPage=='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="category.php"  class="<?= $currentPage=='category.php'?'active':'' ?>">Category</a>
    <a href="products.php"  class="<?= $currentPage=='products.php'?'active':'' ?>">Products</a>
    <a href="users.php"     class="<?= $currentPage=='users.php'?'active':'' ?>">Users</a>
    <a href="profile.php"   class="<?= $currentPage=='profile.php'?'active':'' ?>">Profile</a>
</div>

<style>
body { 
    background-color: #F3F4F6;
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
}

/* ✅ SIDEBAR - SAME AS PROFILE PAGE */
.sidebar { 
    background-color: #0F172A;  
    min-height: 100vh; 
    padding-top: 30px; 
    position: fixed; 
    width: 220px; 
    box-shadow: 3px 0 10px rgba(0,0,0,0.25);
}

/* ✅ SIDEBAR BRAND */
.sidebar h3 {
    color: #fff;
    text-align: center;
    margin-bottom: 30px;
    font-size: 24px;
    letter-spacing: 2px;
    font-weight: bold;
}

/* ✅ SIDEBAR LINKS */
.sidebar a { 
    color: #E5E7EB;
    display: block; 
    padding: 14px 20px; 
    margin: 10px; 
    border-radius: 10px; 
    text-decoration: none; 
    font-size: 18px; 
    font-weight: 500;
    transition: all 0.3s ease; 
}

/* ✅ HOVER EFFECT */
.sidebar a:hover { 
    background-color: #1E293B;
    color: #fff;
}

/* ✅ ACTIVE LINK */
.sidebar a.active {
    background-color: #1E293B;
    color: #fff;
    font-weight: 600;
}

/* ✅ MAIN CONTENT SPACING (USE THIS CLASS ON EVERY PAGE) */
.main,
.main-content {
    margin-left: 240px;
    padding: 40px;
}
</style>


