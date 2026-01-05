<?php
include_once("conn.php");

if (isset($_POST['BtnReg'])) {
    $uname = mysqli_real_escape_string($con, $_POST['txtuname']);
    $pwd   = mysqli_real_escape_string($con, $_POST['txtpwd']);
    $mail  = mysqli_real_escape_string($con, $_POST['txtemail']);
    $gen   = isset($_POST['gender']) ? $_POST['gender'] : '';
    $hbb   = isset($_POST['hbb']) ? implode(",", $_POST['hbb']) : '';

    $qry = "INSERT INTO tbluser VALUES (NULL,'$uname','$pwd','$mail','$gen','$hbb')";
    $x = mysqli_query($con, $qry) or die(mysqli_error($con));

    if ($x > 0) {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Registration</title>
  <?php include("topscript.php"); ?>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand text-theme fw-bold" href="index.php">MyShop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="clogin.php">Login</a></li>
        <li class="nav-item"><a class="nav-link active" href="cregister.php">Register</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Register Form -->
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4">
        <h3 class="text-center text-theme mb-4">Create Account</h3>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="txtuname" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="txtpwd" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="txtemail" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Gender</label><br>
            <div class="form-check form-check-inline">
              <input type="radio" name="gender" value="Male" class="form-check-input" required>
              <label class="form-check-label">Male</label>
            </div>
            <div class="form-check form-check-inline">
              <input type="radio" name="gender" value="Female" class="form-check-input" required>
              <label class="form-check-label">Female</label>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Hobbies</label><br>
            <div class="form-check form-check-inline">
              <input type="checkbox" name="hbb[]" value="Cricket" class="form-check-input">
              <label class="form-check-label">Cricket</label>
            </div>
            <div class="form-check form-check-inline">
              <input type="checkbox" name="hbb[]" value="Vollyball" class="form-check-input">
              <label class="form-check-label">Vollyball</label>
            </div>
            <div class="form-check form-check-inline">
              <input type="checkbox" name="hbb[]" value="Hockey" class="form-check-input">
              <label class="form-check-label">Hockey</label>
            </div>
            <div class="form-check form-check-inline">
              <input type="checkbox" name="hbb[]" value="Football" class="form-check-input">
              <label class="form-check-label">Football</label>
            </div>
          </div>

          <button type="submit" name="BtnReg" class="btn btn-theme w-100">Register</button>
        </form>

        <?php if (isset($success) && $success) { ?>
          <div class="alert alert-success mt-3 text-center">
            Registered Successfully 🎉 <br>
            <a href="clogin.php" class="text-theme">Go to Login</a>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="text-center">
  <p class="copy">&copy; <?php echo date("Y"); ?> MyShop. All rights reserved.</p>
</footer>

</body>
</html>
