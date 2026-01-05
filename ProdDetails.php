<?php
session_start();
include_once("conn.php");

// Product ID GET thi lai
if (!isset($_GET['pid'])) {
    die("Invalid Product Request");
}
$pid = (int)$_GET['pid'];

// Product fetch query
$qry = "SELECT p.*, c.categoryname 
        FROM tblpro p 
        JOIN tblcat c ON p.categoryid=c.categoryid
        WHERE p.productid = $pid";
$res = mysqli_query($con, $qry);
$product = mysqli_fetch_assoc($res);

if (!$product) {
    die("❌ Product not found!");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "topscript.php"; ?>
    <style>
        .product-img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .btn-theme { background-color:#007bff; color:#fff; }
        .btn-theme:hover { background-color:#0056b3; color:#fff; }
    </style>
</head>
<body class="container-fluid bg-light text-dark">

<?php include "nav.php"; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-5 text-center">
            <img src="images/<?= htmlspecialchars($product['img']) ?>" 
                 alt="<?= htmlspecialchars($product['title']) ?>" 
                 class="product-img shadow">
        </div>
        <div class="col-md-7">
            <h2 class="mb-3 text-theme"><?= htmlspecialchars($product['title']) ?></h2>
            <p><strong>MRP:</strong> Rs. <?= $product['mrp'] ?></p>
            <p><strong>Price:</strong> Rs. <?= $product['price'] ?></p>
            <p><strong>Category:</strong> <?= htmlspecialchars($product['categoryname']) ?></p>
            <p><strong>Description:</strong> <?= htmlspecialchars($product['des']) ?></p>

            <button class="btn btn-theme add-to-cart" data-pid="<?= (int)$product['productid'] ?>">
                🛒 Add to Cart
            </button>
            <a href="cviewproduct.php" class="btn btn-secondary">⬅ Back to Products</a>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $(".add-to-cart").click(function(){
        var pid = $(this).data("pid");
        $.post("add_to_cart.php", { pid: pid }, function(response){
            alert(response);
        });
    });
});
</script>
</body>
</html>
