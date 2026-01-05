<?php
session_start();
include_once("conn.php");

if(isset($_GET['id']) && isset($_GET['oid'])){
    $detailid = intval($_GET['id']);
    $orderid = intval($_GET['oid']);

    // Delete item from tblorderdetails
    $q = "DELETE FROM tblorderdetails WHERE detailid=$detailid";
    mysqli_query($con, $q);

    // Recalculate order total
    $q2 = "SELECT SUM(subtotal) as total FROM tblorderdetails WHERE orderid=$orderid";
    $res = mysqli_query($con, $q2);
    $row = mysqli_fetch_assoc($res);
    $newTotal = $row['total'] ?? 0;

    mysqli_query($con, "UPDATE tblorder SET totalamout=$newTotal WHERE orderid=$orderid");

    // Redirect back
    header("Location: orders.php");
    exit;
}
?>
