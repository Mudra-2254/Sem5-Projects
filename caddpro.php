<?php

	include_once("conn.php");
	$qry="select * from tblcat";
	$res=mysqli_query($con,$qry);

	if(isset($_REQUEST['btnadd']))
	{
		$title=$_REQUEST['txttitle'];
		$mrp=$_REQUEST['txtmrp'];
		$price=$_REQUEST['txtprice'];
		$cat=$_REQUEST['txtcatid'];
		$des=$_REQUEST['txtdes'];
		$img=$_FILES['fup']['name'];
		
		copy($_FILES['fup']['tmp_name'],"images/".$img) or die("image cannot be inserted");

		$qry="insert into tblpro values(null,'$title','$mrp','$price','$cat','$des','$img')";
		mysqli_query($con,$qry) or die($qry);	
	}
?>

<html>
	<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Products</title>
    <link rel="stylesheet" href="Assets/bootstrap.min.css">
    <script type="text/javascript" src="Assets/bootstrap.min.js"></script>
	</head>
	<body style="background-image: url('images/female1.jpg');">

	<nav style="background-color: #DAD4B5;">
            <div class="row">
                <div class="col-md-2 row">
                    <div class="col-md-8">
                        <h3 class="mt-3 text-dark px-4"><i><i class="text-danger">CLO</i>CKSY</i></h3>
                    </div>
                    <div class="col-md-4 mt-4">
                        Hub
                    </div>
                </div>
                <div class="col-md-8">
                    <ul class="nav p-2">
                        <li class="nav-item p-3"><a href="chome.php" class="nav-link text-dark">Home</a></li>
                        <li class="nav-item p-3"><a href="caboutus.php" class="nav-link text-dark">About Us</a></li>
                        <li class="nav-item p-3"><a href="cviewproduct.php" class="nav-link text-dark">Product</a></li>
                        <li class="nav-item p-3"><a href="cfeedback.php" class="nav-link text-dark">Feedback</a></li>
                        <li class="nav-item p-3"><a href="contactus.php" class="nav-link text-dark">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-md-2 row mt-3">
                    <div class="col-md-12">
						<div class="col-md-12">
							<div class="media p-2">
							<a href="orders.php" class="text-dark">
							<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
								class="bi bi-cart-fill" viewBox="0 0 16 16">
								<path
								d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
							</svg>
							</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							<form method="post">
								<input type="submit" class="btn btn-outline-dark" name="btnLogOut" value="Log Out">
							</form>
							</div>  
						</div>   
                    </div>   
                </div>
            </div>
        </nav>

		<form method="post" enctype="multipart/form-data">
			<table class="container table table bordered table responsive table hover bg-transprent text-light">
			<h1 align="center" style="color:light;padding:10px;" class="text-light">Enter Products:</h1>
				<tr>
					<td>ID</td>
					<td>
						<input type="text" name="txtid">
					</td>
				</tr>
				<tr>	
					<td>Title</td>
					<td>
						<input name="txttitle">
					</td>
				</tr>
				<tr>	
					<td>MRP</td>
					<td>
						<input name="txtmrp">
					</td>
				</tr>
				<tr>	
					<td>Price</td>
					<td>
						<input  type="text" name="txtprice">
					</td>
				</tr>
				<tr>	
					<td>CategoryID</td>
					<td>
						<select name="txtcatid">
							<?php 
								while($x=mysqli_fetch_array($res))
								{
							?>
								<option value="<?php echo $x['categoryid']?>">
								<?php echo $x['categoryname'] ?></option>
							<?php
								}
							?>
						</select>
					</td>
				</tr>
				<tr>	
					<td>Description</td>
					<td>
						<input type="text" name="txtdes">
					</td>
				</tr>
				<tr>	
					<td>Images</td>
					<td>
						<input type="file" name="fup">
					</td>
				</tr>
				<tr>
					<td colspan="2" align="center">
                    <a href="cviewproduct.php" class="text-light"><input type="submit" name="btnadd" value="TO ADD PRODUCT" class=" w-25 btn btn-outline-warning" ></a>
					</td>
				</tr>
			</table>
		</form>
		
		<footer class="footer p-3 text-dark">
            <div class="row" style="background-color: #DAD4B5;">
                
                <div class="col-md-2">
                    <p><h4>Discover</h4></p>
                    Website editors<br>
                    Online retail<br>
                    Get started<br>
                    Services<br>
                </div>
                <div class="col-md-2">
                    <p><h4>About</h4></p>
                    Contact<br>
                    Services<br>
                    Team<br>
                </div>
                <div class="col-md-2">
                    <p><h4>Follow us</h4></p>
                    Facebook<br>
                    Instagram<br>
                    Youtube<br>
                </div>
                <div class="col-md-2">
                    <p><h4>We Accept</h4></p>
                    <div class="img">
                        <img src="images/apple.png" height="30px" alt="">
                        <img src="images/master1.png" height="40px" alt="">
                        <img src="images/visa.png" height="40px" alt="">
                    </div>
                </div>
                <div class="col-md-2">
                    <p><h4>Our Company</h4></p>
                    Privacy Policy<br>
                    Delivery Info<br>
                    Refund Policy<br>
                    Terms of Services<br>
                </div>
                <div class="col-md-2">
                    <p><h4>Help</h4></p>
                    FAQ<br>
                    Support<br>
                    Knowledge Base<br>
                </div>
                <h3 align="center" class="pt-3"><i>NEWLY TRENDS HUB</i></h3>
                <h6 align="center">E-mail:Clocksytherealwatchstore@gmail.com</h6>
            </div>
        </footer>
	</body>
</html>