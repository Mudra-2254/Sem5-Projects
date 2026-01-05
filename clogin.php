<?php
include_once("conn.php");

if(isset($_REQUEST['btnlogin']))
{
    $uname = mysqli_real_escape_string($con, $_REQUEST['txtuname']);
    $pwd   = mysqli_real_escape_string($con, $_REQUEST['txtpwd']);

    $x = mysqli_query($con, "SELECT * FROM tbluser WHERE username='$uname' AND password='$pwd'");

    if(mysqli_num_rows($x) > 0)
    {
        $unifo = mysqli_fetch_array($x);
        $_SESSION['uid']   = $unifo['userid'];
        $_SESSION['uname'] = $unifo['username'];
        $_SESSION['pwd']   = $unifo['password'];
        header("location:cviewproduct.php");
        exit;
    }
    else {
        $error = "Invalid Username or Password!";
    }
}
?>
<html>
<head>
    <title>Client Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include("topscript.php"); ?>

    <style>
        html, body {
            height: 100%;
        }

        body {
            background-color: #F8F5FA; /* Light Lavender */
        }

        .text-theme {
            color: #b39cd0 !important;
        }

        .card {
            border-radius: 16px;
            backdrop-filter: blur(6px);
        }

        .btn-theme {
            background-color: #b39cd0; /* lavender */
            color: #fff;
            font-weight: 600;
            border: 2px solid #b39cd0; /* outline same color */
            transition: all 0.3s ease;
        }

        .btn-theme:hover {
            background-color: #fff;   /* hover → white */
            color: #b39cd0;           /* text lavender */
            border: 2px solid #b39cd0;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(179, 156, 208, 0.4);
        }
    </style>
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card p-4 shadow-lg" style="max-width: 420px; width: 100%;">
        <div class="text-center mb-4">
            <h2 class="text-theme fw-bold">Client Login</h2>
            <hr>
        </div>

        <?php if(!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= $error; ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label for="txtuname" class="form-label fw-semibold">Username</label>
                <input type="text" name="txtuname" id="txtuname" class="form-control" placeholder="Enter your username" required>
            </div>
            <div class="mb-3">
                <label for="txtpwd" class="form-label fw-semibold">Password</label>
                <input type="password" name="txtpwd" id="txtpwd" class="form-control" placeholder="Enter your password" required>
            </div>
            <div class="d-grid gap-2">
                <input type="submit" value="Login" name="btnlogin" class="btn btn-theme">
                <a href="cregister.php" class="text-center mt-2">New user? <span class="text-theme">Register</span></a>
            </div>
        </form>
    </div>
</div>

</body>
</html>





