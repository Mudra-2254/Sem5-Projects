<?php
session_start();
include 'conn.php';

$currentPage = basename($_SERVER['PHP_SELF']); // for sidebar active link

// Status mapping
$statusText = ["Ordered", "Shipped", "Out for Delivery", "Delivered"];

// Fetch all orders with user info
$orders = mysqli_query($con, "
    SELECT o.orderid, o.orderdate, o.totalamout, o.status, u.username, u.email
    FROM tblorder o
    JOIN tbluser u ON o.userid = u.userid
    ORDER BY o.orderdate DESC
") or die("Cannot fetch orders");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Orders - VENERA</title>
<link rel="stylesheet" href="assets/bootstrap.min.css">
<style>
body { font-family: Arial, sans-serif; background:#F9FAFB; margin:0; padding:0; }
.sidebar { position:fixed; top:0; left:0; height:100%; width:220px; background:#1F2937; padding-top:20px; }
.sidebar a { display:block; color:#fff; padding:12px 20px; text-decoration:none; margin:5px 10px; border-radius:8px; }
.sidebar a.active { background:#4B5563; font-weight:600; }
.sidebar a:hover { background:#374151; }
.content { margin-left:240px; padding:30px; }
table { width:100%; border-collapse:collapse; margin-bottom:30px; }
th, td { padding:10px; border:1px solid #ccc; text-align:center; vertical-align:middle; }
th { background:#1F2937; color:#fff; }
td img { width:80px; height:80px; object-fit:cover; border-radius:5px; }
h4 { margin-top:30px; margin-bottom:10px; font-weight:500; }
.no-orders { text-align:center; font-size:1.2rem; color:#555; margin-top:50px; }
.status-dropdown { width:160px; display:inline-block; }
.update-btn { margin-left:10px; }
@media(max-width:768px){
    .sidebar{width:100%;position:relative;}
    .content{margin-left:0;}
    td img{width:50px;height:50px;}
}
</style>
</head>
<body>

<div class="sidebar">
    <h3 class="text-center text-white py-3">VENERA</h3>
    <a href="dashboard.php">Dashboard</a>
    <a href="category.php">Category</a>
    <a href="products.php">Products</a>
    <a href="users.php">Users</a>
    <a href="order-admin.php" class="active">Orders</a>
    <a href="profile.php">Profile</a>
</div>

<div class="content">
    <h1 class="text-center mb-5">All Orders</h1>

    <?php if(mysqli_num_rows($orders) == 0): ?>
        <p class="no-orders">No orders found.</p>
    <?php else: ?>
        <?php while($order = mysqli_fetch_assoc($orders)): ?>
            <h4>
                Order #<?= htmlspecialchars($order['orderid']) ?> |
                Customer: <?= htmlspecialchars($order['username']) ?> |
                Email: <?= htmlspecialchars($order['email']) ?> |
                Date: <?= htmlspecialchars($order['orderdate']) ?> |
                Total: ₹<?= number_format($order['totalamout'], 2) ?>
            </h4>
            
            <?php
            // Fetch items for this order
            $details = mysqli_query($con, "
                SELECT od.qty, od.price, p.title, p.img 
                FROM tblorderdetails od
                JOIN tblpro p ON od.productid = p.productid
                WHERE od.orderid = ".$order['orderid']."
            ");
            $items = [];
            while($row = mysqli_fetch_assoc($details)) {
                $items[] = $row;
            }
            ?>
            
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Product Photo</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($items as $index => $item): 
                    $imgPath = 'assets/images/' . $item['img'];
                    if(empty($item['img']) || !file_exists($imgPath)){
                        $imgPath = 'assets/images/placeholder.png';
                    }
                ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($imgPath) ?>" alt="<?= htmlspecialchars($item['title']) ?>"></td>
                        <td><?= htmlspecialchars($item['title']) ?></td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
                        <td><?= htmlspecialchars($item['qty']) ?></td>
                        <td>₹<?= number_format($item['price'] * $item['qty'], 2) ?></td>
                        
                        <?php if($index === 0): ?>
                            <td rowspan="<?= count($items) ?>">
                                <select class="form-select form-select-sm status-dropdown" data-order="<?= $order['orderid'] ?>">
                                    <?php foreach($statusText as $key=>$val): ?>
                                        <option value="<?= $key ?>" <?php if($key==$order['status']) echo "selected"; ?>><?= $val ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-sm btn-success update-btn" data-order="<?= $order['orderid'] ?>">Update</button>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<script src="assets/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Update order status via AJAX
$(document).ready(function(){
    $(".update-btn").click(function(){
        var orderId = $(this).data("order");
        var status = $(".status-dropdown[data-order='"+orderId+"']").val();

        $.post("admin_update_order.php", {orderid: orderId, status: status}, function(resp){
            alert(resp);
            location.reload(); // refresh to reflect changes
        });
    });
});
</script>
</body>
</html>










