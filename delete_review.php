<?php
session_start();
include_once("conn.php");

if(!isset($_SESSION['uid'])){
    echo "You must be logged in.";
    exit;
}

$uid = $_SESSION['uid'];
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if(!isset($_POST['rid'])){
    echo "Invalid request.";
    exit;
}

$rid = (int)$_POST['rid'];
$res = mysqli_query($con, "SELECT userid FROM tblreview WHERE reviewid=$rid");
if(!$res || mysqli_num_rows($res) == 0){
    echo "Review not found.";
    exit;
}
$row = mysqli_fetch_assoc($res);

if($row['userid'] != $uid && !$isAdmin){
    echo "You are not allowed to delete this review.";
    exit;
}

$delete = mysqli_query($con, "DELETE FROM tblreview WHERE reviewid=$rid");
if($delete){
    echo "success";
} else {
    echo "Error deleting review: " . mysqli_error($con);
}
?>


