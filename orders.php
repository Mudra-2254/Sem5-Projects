<?php
session_start();
include_once("conn.php");

// ✅ Ensure user is logged in
$uid = isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
if ($uid === 0) {
    header("Location: login.php");
    exit;
}

// ✅ Fetch all orders with their items
$q = "
    SELECT o.orderid, o.orderdate, o.totalamout, o.status,
           d.detailid, d.qty, d.price, d.subtotal, 
           p.title, p.img
    FROM tblorder o
    JOIN tblorderdetails d ON o.orderid = d.orderid
    JOIN tblpro p ON d.productid = p.productid
    WHERE o.userid = $uid
    ORDER BY o.orderdate DESC
";

$res = mysqli_query($con, $q);
if (!$res) {
    die("Database query failed: " . mysqli_error($con));
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <?php include "topscript.php"; ?>
    <style>
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .subtotal { font-weight: bold; color: #28a745; }
        .table thead { background: #f8f9fa; }
    </style>
</head>
<body class="container-fluid bg-light text-dark">
<?php include "nav.php"; ?>

<div class="container mt-4">
    <h1 class="text-center text-theme mb-4">📦 My Orders</h1>

    <?php if (mysqli_num_rows($res) == 0): ?>
        <div class="alert alert-warning text-center">
            You have not placed any orders yet.
        </div>
    <?php else: ?>
        <table class="table table-bordered table-hover bg-white shadow-sm">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($res)): 
                $status = (int)$row['status'];
                $imgPath = !empty($row['img']) ? "images/" . htmlspecialchars($row['img']) : "images/placeholder.png";
            ?>
                <tr>
                    <td><?= $row['orderid'] ?></td>
                    <td><?= $row['orderdate'] ?></td>
                    <td>
                        <img src="<?= $imgPath ?>" 
                             alt="<?= htmlspecialchars($row['title']) ?>" 
                             class="product-img">
                    </td>
                    <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                    <td><?= $row['qty'] ?></td>
                    <td>Rs.<?= $row['price'] ?></td>
                    <td class="subtotal">Rs.<?= $row['subtotal'] ?></td>
                    <td>
                        <?php 
                            if ($status === 0) {
                                echo '<span class="badge bg-success">Confirmed</span>';
                            } elseif ($status === 1) {
                                echo '<span class="badge bg-primary">Shipped</span>';
                            } elseif ($status === 2) {
                                echo '<span class="badge bg-warning text-dark">Out for Delivery</span>';
                            } elseif ($status === 3) {
                                echo '<span class="badge bg-dark">Delivered</span>';
                            } else {
                                echo '<span class="badge bg-secondary">Pending</span>';
                            }
                        ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>

</body>
</html>








