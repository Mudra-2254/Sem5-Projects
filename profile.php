<?php
include_once("conn.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="Assets/bootstrap.min.css">

    <style>
        body {
            background-color: #F3F4F6;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            background-color: #0F172A;
            width: 220px;
            height: 100vh;
            position: fixed;
            padding-top: 30px;
        }

        .sidebar h3 {
            color: white;
            text-align: center;
            margin-bottom: 25px;
            font-size: 24px;
            letter-spacing: 1px;
        }

        .sidebar a {
            color: #E5E7EB;
            display: block;
            padding: 14px 20px;
            text-decoration: none;
            font-size: 18px;
            margin: 10px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #1E293B;
            color: white;
        }

        /* Main Content */
        .main-content {
            margin-left: 240px;
            padding: 40px;
        }

        /* Profile Card */
        .profile-card {
            background: white;
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }

        .profile-img {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #0F172A;
            box-shadow: 0 4px 12px rgba(0,0,0,0.18);
        }

        .label-text {
            font-size: 20px;
            font-weight: 600;
            color: #374151;
        }

        .value-text {
            font-size: 20px;
            color: #111827;
        }

        hr {
            border-color: #D1D5DB;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>VENERA</h3>
    <a href="dashboard.php">Dashboard</a>
    <a href="category.php">Category</a>
    <a href="products.php">Products</a>
    <a href="users.php">Users</a>
    <a href="profile.php" class="active">Profile</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <div class="profile-card">

        <div class="text-center mb-4">
            <img src="images/bgph_1.jpg" class="profile-img">
            <h2 class="mt-3" style="font-weight:700; color:#0F172A;">Admin Profile</h2>
        </div>

        <hr>

        <div class="row mt-4">

            <div class="col-md-6 mb-4">
                <p class="label-text">Name:</p>
                <p class="value-text">admin</p>
            </div>

            <div class="col-md-6 mb-4">
                <p class="label-text">Email:</p>
                <p class="value-text">admin@gmail.com</p>
            </div>

        </div>

    </div>

</div>

</body>
</html>

