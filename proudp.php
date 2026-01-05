<?php
include_once("conn.php");
$id=$_REQUEST['uid'];
$qry="select * from tblproduct where productid=$id";
$x=mysqli_query($con,$qry) or die($qry);
$pinfo=mysqli_fetch_array($x);

$qry="select * from tblcategory";
$res=mysqli_query($con,$qry) or die($qry);

 if(isset($_REQUEST['btnudp']))
 {
     
     $title=$_REQUEST['txttitle'];
     $mrp=$_REQUEST['txtmrp'];
     $price=$_REQUEST['txtp'];
     $desc=$_REQUEST['txtdes'];
     $catid=$_REQUEST['txtcid'];
     if($image=$_FILES['fup']['name']=="")
     {
         $image=$pinfo["image"];
     }

 }

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <script src="assets/angular.min.js"></script>
    <script src="assets/angular-route.min.js"></script>
</head>
<body>
    <form class="border border-1 p-3" method="post" enctype="multipart/form-data">
        <h1 class="text-center">Products</h1>
        <div class="mb-3">
            <label class="fs-4 mb-3">PRODUCT ID:</label>
            <input type="text" class="form-control" name="txtpid" id="">
        </div>
        <div class="mb-3">
            <label class="fs-4 mb-3">TITLE:</label>
            <input type="text" class="form-control" name="txttitle" id="">
        </div>
        <div class="mb-3">
            <label class="fs-4 mb-3">MRP:</label>
            <input type="text" class="form-control" name="txtmrp" id="">
        </div>
        <div class="mb-3">
            <label class="fs-4 mb-3">PRICE:</label>
            <input type="text" class="form-control" name="txtp" id="">
        </div>
	
	<div class="mb-3">
            <label class="fs-4 mb-3">CATEGORY ID:</label>
            <input type="text" class="form-control" name="txtcid" id="">
        </div>
	
	<div class="mb-3">
            <label class="fs-4 mb-3">DESCRIPTION:</label>
            <input type="text" class="form-control" name="txtdes" id="">
        </div>

	<div class="mb-3">
            <label class="fs-4 mb-3">IMAGE:</label>
            <input type="file" class="form-control" name="fup" id="">
        </div>

        <div class="d-flex justify-content-evenly">
            <input type="submit" value="INSERT" class="w-25 btn btn-dark" name="btnadd">
            <input type="submit" value="UPDATE" class="w-25 btn btn-dark" name="btnupd">
            <input type="submit" value="DELETE" class="w-25 btn btn-dark" name="btndel">
        </div>

        
    </form>
</body>
</html>