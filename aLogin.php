<?php
include_once("conn.php");

if(isset($_REQUEST['btnlogin']))
{
	$uname=$_REQUEST['txtuname'];
	$pwd=$_REQUEST['txtpwd'];

	if($uname=='admin' && $pwd=='admin123' )
    {
        header("location:dashboard.php");
    }
}
?>

<html>
	<head>
		<title>Session Login</title>
		<meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" type="text/css" href="Assets/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="Assets/bootstrap.min.js">
        <link href="Assets/bootstrap.min.css" rel="stylesheet">
        <link href="https://getbootstrap.com/docs/5.2/assets/css/docs.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
	</head>

	<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%; background-color: #f8f9fa;">
            <div class="text-center mb-4">
                <h2 class="text-danger fw-bold">Admin Login</h2>
                <hr>
            </div>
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
                    <input type="submit" value="Login" name="btnlogin" class="btn btn-danger">
                    <input type="reset" value="Reset" name="btnRes" class="btn btn-outline-secondary">
                </div>
            </form>
        </div>
    </div>
</body>
</html>