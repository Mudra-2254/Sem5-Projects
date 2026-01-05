<?php
session_start();
include_once("conn.php");

// Check login
if(!isset($_SESSION['uid'])){
    echo "You must be logged in to edit reviews.";
    exit;
}

$uid = $_SESSION['uid'];
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Validate request
if(!isset($_POST['rid']) || !isset($_POST['review']) || !isset($_POST['rating'])){
    echo "Invalid request.";
    exit;
}

$rid = (int)$_POST['rid'];
$rating = (int)$_POST['rating'];
$reviewText = mysqli_real_escape_string($con, $_POST['review']);

// Fetch review owner
$res = mysqli_query($con, "SELECT userid FROM tblreview WHERE reviewid=$rid");
if(!$res || mysqli_num_rows($res) == 0){
    echo "Review not found.";
    exit;
}
$row = mysqli_fetch_assoc($res);

// Check permission
if($row['userid'] != $uid && !$isAdmin){
    echo "You are not allowed to edit this review.";
    exit;
}

// Update review
$qry = "UPDATE tblreview SET rating=$rating, reviewtext='$reviewText' WHERE reviewid=$rid";
if(mysqli_query($con, $qry)){
    echo "Review updated successfully.";
} else {
    echo "Error updating review: " . mysqli_error($con);
}
?>






