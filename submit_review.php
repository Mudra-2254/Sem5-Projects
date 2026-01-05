<?php
session_start();
include_once("conn.php");

// ✅ Check if user is logged in
if(!isset($_SESSION['uid'])){
    echo "You must be logged in to submit a review.";
    exit;
}

$uid = $_SESSION['uid'];

// ✅ Validate POST data
if(!isset($_POST['pid'], $_POST['rating'], $_POST['review'])){
    echo "Incomplete form submission.";
    exit;
}

$pid = (int)$_POST['pid'];
$rating = (int)$_POST['rating'];
$review = mysqli_real_escape_string($con, trim($_POST['review']));

// Optional: validate rating
if($rating < 1 || $rating > 5){
    echo "Invalid rating value.";
    exit;
}

// ✅ Insert review into database
$qry = "INSERT INTO tblreview (productid, userid, rating, reviewtext) 
        VALUES ($pid, $uid, $rating, '$review')";

if(mysqli_query($con, $qry)){
    echo "Review submitted successfully!";
} else {
    echo "Error: " . mysqli_error($con);
}
?>

