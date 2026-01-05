<?php
session_start();
include("conn.php");

if (!isset($_SESSION['order_success'])) {
    header("Location: orders.php");
    exit;
}
$order = $_SESSION['order_success'];
unset($_SESSION['order_success']);

$q = "SELECT d.*, p.title, p.img 
      FROM tblorderdetails d 
      JOIN tblpro p ON d.productid=p.productid 
      WHERE d.orderid={$order['id']}";
$items = mysqli_query($con, $q);
?>
<html>
<head>
   <title>Order Success</title>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
   <div class="card shadow-lg p-4">
      <h2 class="text-success text-center">✅ Order Placed Successfully!</h2>
      <p class="text-center">
         <strong>Order ID:</strong> #<?= $order['id'] ?> <br>
         <strong>Date:</strong> <?= $order['date'] ?> <br>
         <strong>Total:</strong> Rs. <?= $order['total'] ?>
      </p>

      <h5>🛍️ Order Summary</h5>
      <table class="table table-bordered">
         <thead>
            <tr>
               <th>Image</th><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th>
            </tr>
         </thead>
         <tbody>
         <?php while($it = mysqli_fetch_assoc($items)) { ?>
            <tr>
               <td><img src="images/<?= $it['img']?>" width="50"></td>
               <td><?= $it['title']?></td>
               <td><?= $it['qty']?></td>
               <td>Rs.<?= $it['price']?></td>
               <td>Rs.<?= $it['subtotal']?></td>
            </tr>
         <?php } ?>
         </tbody>
      </table>

      <div class="text-center mt-3">
         <a href="orders.php" class="btn btn-primary">View My Orders</a>
         <a href="products.php" class="btn btn-outline-dark">Continue Shopping</a>
      </div>
   </div>
</div>

</body>
</html>

