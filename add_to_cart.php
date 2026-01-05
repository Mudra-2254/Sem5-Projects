<?php
session_start();
include_once("conn.php");

// Testing maate UID set
if (!isset($_SESSION['uid'])) {
    $_SESSION['uid'] = 1;
}
$uid = (int)$_SESSION['uid'];

if (isset($_POST['pid'])) {
    $pid = (int)$_POST['pid'];

    // Check karo product already cart ma che ke nai
    $check = mysqli_query($con, "SELECT * FROM tblcart WHERE userid=$uid AND productid=$pid");
    if (mysqli_num_rows($check) > 0) {
        // Already che to qty +1
        mysqli_query($con, "UPDATE tblcart SET qty = qty + 1 WHERE userid=$uid AND productid=$pid");
        echo "Quantity updated in cart.";
    } else {
        // Navo product add karo
        mysqli_query($con, "INSERT INTO tblcart(userid, productid, qty) VALUES($uid, $pid, 1)");
        echo "Product added to cart.";
    }
} else {
    echo "Invalid request.";
}
?>
