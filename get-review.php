<?php
session_start();
include_once("conn.php");

// ✅ Validate Product ID
if(!isset($_GET['pid']) || (int)$_GET['pid'] <= 0){
    echo "<p>Invalid product selected.</p>";
    exit;
}

$pid = (int)$_GET['pid'];
$uid = $_SESSION['uid'] ?? 0;  // current login user id

// ✅ Pagination setup
$perPage = 3;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $perPage;

// ✅ Count total reviews
$countQry = "SELECT COUNT(*) AS total FROM tblreview WHERE productid=$pid";
$countRes = mysqli_query($con, $countQry);
$total = mysqli_fetch_assoc($countRes)['total'] ?? 0;
$totalPages = ceil($total / $perPage);

// ✅ Fetch reviews with pagination
$revQry = "
    SELECT r.reviewid, r.reviewtext AS review, r.rating, r.userid, u.username
    FROM tblreview r
    JOIN tbluser u ON r.userid = u.userid
    WHERE r.productid = $pid
    ORDER BY r.reviewid DESC
    LIMIT $offset, $perPage
";
$revRes = mysqli_query($con, $revQry);

if(!$revRes){
    echo "<p>Error fetching reviews.</p>";
    exit;
}

if(mysqli_num_rows($revRes) == 0){
    echo "<p class='text-muted'>No reviews yet.</p>";
    exit;
}

// ✅ Output reviews
while($rev = mysqli_fetch_assoc($revRes)){
    $rRating = (float)$rev['rating'];
    $rFull = floor($rRating);
    $rHalf = ($rRating - $rFull >= 0.5);
    $rEmpty = 5 - $rFull - ($rHalf ? 1 : 0);
    
    echo '<div class="review-card">';
    echo '<strong class="text-theme">'.htmlspecialchars($rev['username']).'</strong> ';
    echo '<span class="rating">';
    for($i=0;$i<$rFull;$i++) echo "★";
    if($rHalf) echo "⯪";
    for($i=0;$i<$rEmpty;$i++) echo "<span class=\"empty\">★</span>";
    echo " ($rRating/5)";
    echo '</span>';
    echo '<div>'.nl2br(htmlspecialchars($rev['review'])).'</div>';

    // ✅ Show Edit button only for review owner
    if($uid == $rev['userid']){
        echo '<button class="btn btn-sm btn-warning edit-review" 
                data-rid="'.$rev['reviewid'].'" 
                data-rating="'.$rev['rating'].'" 
                data-review="'.htmlspecialchars($rev['review']).'">Edit</button>';
    }

    echo '</div>';
}

// ✅ Pagination links
if($totalPages > 1){
    echo '<nav><ul class="pagination mt-2">';
    for($p=1;$p<=$totalPages;$p++){
        $active = ($p == $page) ? "active" : "";
        echo "<li class='page-item $active'>
                <a class='page-link load-reviews' href='#' data-page='$p'>$p</a>
              </li>";
    }
    echo '</ul></nav>';
}
?>


