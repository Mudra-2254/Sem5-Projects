<?php
session_start();
include 'conn.php';

// Check if request is valid
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = intval($_POST['orderid']);
    $status  = intval($_POST['status']); // 0=Ordered,1=Shipped,2=Out for Delivery,3=Delivered

    // Validate input
    if ($orderId <= 0 || $status < 0 || $status > 3) {
        echo "Invalid request!";
        exit;
    }

    // Update status in DB
    $query = "UPDATE tblorder SET status = ? WHERE orderid = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "ii", $status, $orderId);

    if (mysqli_stmt_execute($stmt)) {
        echo "✅ Order #$orderId updated successfully!";
    } else {
        echo "❌ Failed to update order!";
    }

    mysqli_stmt_close($stmt);
} else {
    echo "Invalid access!";
}
?>
