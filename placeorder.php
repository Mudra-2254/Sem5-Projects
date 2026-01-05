<?php
session_start();
include("conn.php");

if (!isset($_SESSION['uid'])) {
    echo "<script>alert('Please login to place order'); window.location='login.php';</script>";
    exit;
}

$userid = $_SESSION['uid'];

// cart fetch
$cartQry = mysqli_query($con,"SELECT c.*, p.price 
                              FROM tblcart c 
                              JOIN tblpro p ON c.productid = p.productid 
                              WHERE c.userid=$userid");

if (mysqli_num_rows($cartQry) == 0) {
    echo "<script>alert('Your cart is empty.'); window.location='products.php';</script>";
    exit;
}

// total
$totalAmount = 0;
while ($row = mysqli_fetch_assoc($cartQry)) {
    $totalAmount += ($row['qty'] * $row['price']);
}
mysqli_data_seek($cartQry, 0);

// insert order
$orderdate = date('Y-m-d H:i:s');
$insertOrder = "INSERT INTO tblorder(userid, orderdate, totalamout) 
                VALUES($userid, '$orderdate', $totalAmount)";
mysqli_query($con, $insertOrder) or die("Order insert failed: ".mysqli_error($con));

$orderid = mysqli_insert_id($con);

// order details
while ($row = mysqli_fetch_assoc($cartQry)) {
    $pid = $row['productid'];
    $qty = $row['qty'];
    $price = $row['price'];
    $subtotal = $qty * $price;

    mysqli_query($con,"INSERT INTO tblorderdetails(orderid, productid, qty, price, subtotal) 
                      VALUES($orderid, $pid, $qty, $price, $subtotal)")
    or die("Details insert failed: ".mysqli_error($con));
}

// clear cart
mysqli_query($con,"DELETE FROM tblcart WHERE userid=$userid");

// ✅ save in session
$_SESSION['order_success'] = [
    'id' => $orderid,
    'date' => $orderdate,
    'total' => $totalAmount
];

// redirect
header("Location: order_success.php");
exit;
?>
