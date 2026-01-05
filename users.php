<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("conn.php");

$currentPage = basename($_SERVER['PHP_SELF']); 

// DELETE USER
if (isset($_GET['delete'])) {
    $uid = $_GET['delete'];
    mysqli_query($con, "DELETE FROM tbluser WHERE userid='$uid'") or die("delete failed");
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
          <script>
            Swal.fire({
              icon: 'success',
              title: 'Deleted!',
              text: 'User deleted successfully',
              confirmButtonColor: '#3085d6'
            }).then(() => { window.location='users.php'; });
          </script>";
}

// FETCH USERS
$res = mysqli_query($con, "SELECT * FROM tbluser ORDER BY userid ASC");

// SEARCH
if (isset($_POST['btnsearch'])) {
    $sname = $_POST['txtsname'];
    $res = mysqli_query($con, "SELECT * FROM tbluser WHERE username LIKE '%$sname%' ORDER BY userid ASC");
}
?>  

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Users</title>

<link rel="stylesheet" href="assets/bootstrap.min.css">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
body {
    background-color: #F9FAFB;
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
}

/* Sidebar */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    width: 220px;
    background-color: #1F2937;
    padding-top: 40px;  /* increased top spacing */
    padding-left: 15px;
    padding-right: 15px;
    box-shadow: 3px 0 10px rgba(0,0,0,0.3);
    z-index: 1000;
}

.sidebar h3 {
    color: #fff;
    text-align: center;
    margin-bottom: 30px;
    font-weight: bold;
    letter-spacing: 2px;
}

.sidebar-link {
    display: block;
    padding: 14px 20px;
    color: #fff;
    font-size: 16px;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
    margin-bottom: 6px;
}
.sidebar-link:hover {
    background-color: #374151;
}
.sidebar-link.active {
    background-color: #4B5563;
    font-weight: 600;
}

/* Main content */
.content {
    margin-left: 220px;
    padding: 25px;
}

/* Table styling */
.table-responsive {
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th {
    background-color: #1F2937;
    color: #fff;
    text-align: center;
    padding: 12px;
    border-radius: 8px;
}

table td {
    text-align: center;
    padding: 12px;
    vertical-align: middle;
}

table tr:hover {
    background-color: rgba(31,41,55,0.08);
    transition: 0.3s;
}

/* Delete button */
.delete-btn {
    background: #dc3545;
    color: white;
    border: none;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    cursor: pointer;
    transition: 0.3s ease;
}
.delete-btn:hover {
    background: #b52a38;
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
    transform: translateY(-2px);
}

/* Search form */
form.d-flex input {
    border-radius: 8px;
}
form.d-flex button {
    border-radius: 8px;
}
</style>

</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3>VENERA</h3>

    <a href="dashboard.php" class="sidebar-link <?= $currentPage=='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="category.php" class="sidebar-link <?= $currentPage=='category.php'?'active':'' ?>">Category</a>
    <a href="products.php" class="sidebar-link <?= $currentPage=='products.php'?'active':'' ?>">Products</a>
    <a href="users.php" class="sidebar-link <?= $currentPage=='users.php'?'active':'' ?>">View Users</a>
    <a href="profile.php" class="sidebar-link <?= $currentPage=='profile.php'?'active':'' ?>">Profile</a>
</div>

<!-- Main Content -->
<div class="content">
    <h1 class="text-center my-3" style="color:#1F2937;">Users List</h1>

    <!-- Search Form -->
    <form method="post" class="d-flex justify-content-center mb-3">
        <input type="text" name="txtsname" class="form-control w-50 me-2" placeholder="Search by username">
        <button type="submit" name="btnsearch" class="btn btn-dark">Search</button>
    </form>

    <!-- Users Table -->
    <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover mb-0">
        <tr>
            <th>User ID</th>
            <th>Username</th>
            <th>Password</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Hobbies</th>
            <th>Actions</th>
        </tr>

        <?php 
        $shownUsers = []; 

        while ($x = mysqli_fetch_array($res)) { 
            if (in_array($x['username'], $shownUsers)) continue;
            $shownUsers[] = $x['username'];
        ?>
        <tr>
            <td><?= $x['userid'] ?></td>
            <td><?= $x['username'] ?></td>
            <td>•••••••••</td>
            <td><?= $x['email'] ?></td>
            <td><?= $x['gender'] ?></td>
            <td><?= $x['hobbies'] ?></td>
            <td>
                <button class="delete-btn" onclick="confirmDelete(<?= $x['userid'] ?>)">
                    <span class="material-icons">delete</span> Delete
                </button>
            </td>
        </tr>
        <?php } ?>

    </table>
    </div>

    <?php include_once('footer.php') ?>
</div>

<script src="assets/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(userid) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = 'users.php?delete=' + userid;
        }
    })
}
</script>

</body>
</html>





