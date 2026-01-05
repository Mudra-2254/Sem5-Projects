<?php
session_start();
include_once("conn.php");

// Check database connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Dummy login check for testing
if (!isset($_SESSION['uid'])) {
    $_SESSION['uid'] = 1;
}
$uid = $_SESSION['uid'];

// ---------------- PAGINATION ----------------
$limit = 6; // Products per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Total count
$countRes = mysqli_query($con, "SELECT COUNT(*) as total FROM tblpro");
$countRow = mysqli_fetch_assoc($countRes);
$totalProducts = $countRow['total'];
$totalPages = ceil($totalProducts / $limit);

// ---------------- FETCH PRODUCTS ----------------
$qry = "
SELECT p.productid, p.title, p.mrp, p.price, p.des, p.img,
       c.categoryname,
       COALESCE(ROUND(AVG(r.rating),1),0) AS avg_rating
FROM tblpro p
JOIN tblcat c ON p.categoryid=c.categoryid
LEFT JOIN tblreview r ON p.productid = r.productid
GROUP BY p.productid, p.title, p.mrp, p.price, p.des, p.img, c.categoryname
ORDER BY p.productid DESC
LIMIT $limit OFFSET $offset
";
$res = mysqli_query($con, $qry);
if(!$res){
    die("Query Error: ".mysqli_error($con));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "topscript.php"; ?>
    <meta charset="UTF-8">
    <title>Products List</title>
    <style>
        .btn-addcart { background-color: #007bff; color: #fff; border-radius:5px; transition:0.3s; }
        .btn-addcart:hover { background-color:#0056b3; transform:scale(1.05); }
        .btn-viewproduct { background-color: #6c757d; color: #fff; border-radius:5px; transition:0.3s; }
        .btn-viewproduct:hover { background-color:#5a6268; transform:scale(1.05); }
        .btn-submit { background-color: #8b2e3b; color: #fff; border-radius:5px; border:none; cursor:pointer; transition:0.3s; }
        .btn-submit:hover { background-color:#5a1a27; transform:scale(1.05); }
        .card-theme { border-radius:12px; overflow:hidden; transition: transform 0.3s, box-shadow 0.3s; }
        .card-theme:hover { transform: translateY(-5px); box-shadow:0 10px 20px rgba(0,0,0,0.2); }
        .rating { color:#FFD700; font-size:1.1rem; }
        .rating .empty { color:#ddd; }
        .review-form { display:none; margin-top:10px; }
        .reviewMsg { margin-top:5px; }
        .review-card { box-shadow:0 1px 3px rgba(0,0,0,0.1); padding:5px; margin-bottom:5px; background:#fff; border-radius:5px; }
        .edit-review-form { margin-top:5px; }
        .pagination a { margin:0 3px; padding:5px 10px; border:1px solid #ccc; border-radius:4px; text-decoration:none; }
        .pagination .active { background:#007bff; color:#fff; border-color:#007bff; }
    </style>
</head>
<body class="container-fluid bg-light text-dark">
<?php include "nav.php"; ?>

<div class="container mt-4">
    <h1 class="text-center text-theme mb-4">Products List</h1>
    <div id="msg" class="text-center mb-3"></div>
    <div class="row">
        <?php while($x = mysqli_fetch_assoc($res)) { 
            $rating = isset($x['avg_rating']) ? $x['avg_rating'] : 0;
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm card-theme">
                <div class="d-flex justify-content-center align-items-center" style="height:220px;">
                    <img src="images/<?php echo htmlspecialchars($x['img']); ?>" 
                         class="card-img-top"
                         alt="<?php echo htmlspecialchars($x['title']); ?>"
                         style="max-height:180px; max-width:90%; object-fit:contain; border-radius:8px;">
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-theme"><?php echo htmlspecialchars($x['title']); ?></h5>
                    <p class="card-text mb-2">
                        <strong>MRP:</strong> Rs. <?php echo htmlspecialchars($x['mrp']); ?><br>
                        <strong>Price:</strong> Rs. <?php echo htmlspecialchars($x['price']); ?><br>
                        <strong>Category:</strong> <?php echo htmlspecialchars($x['categoryname']); ?><br>
                        <strong>Rating:</strong> 
                        <span class="rating">
                            <?php
                            $fullStars = floor($rating);
                            $halfStar = ($rating - $fullStars >= 0.5);
                            $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);

                            if($rating == 0){
                                echo str_repeat("<span class='empty'>★</span>",5);
                            } else {
                                for($i=0;$i<$fullStars;$i++) echo "★";
                                if($halfStar) echo "⯪";
                                for($i=0;$i<$emptyStars;$i++) echo "<span class='empty'>★</span>";
                            }
                            ?>
                            (<?php echo $rating; ?>/5)
                        </span>
                    </p>

                    <button class="btn btn-addcart w-100 mb-2 add-to-cart mt-auto" data-pid="<?php echo (int)$x['productid']; ?>">Add to Cart</button>
                    <a href="ProdDetails.php?pid=<?php echo (int)$x['productid']; ?>" class="btn btn-viewproduct w-100 mb-2">View Product</a>

                    <!-- Review Form Toggle -->
                    <button class="btn btn-sm btn-outline-secondary w-100 mb-2 toggle-review" data-target="reviewForm<?php echo $x['productid']; ?>">Write a Review</button>
                    <div id="reviewForm<?php echo $x['productid']; ?>" class="review-form">
                        <form class="submit-review">
                            <input type="hidden" name="pid" value="<?php echo (int)$x['productid']; ?>">
                            <div class="form-group mb-2">
                                <label for="rating<?php echo $x['productid']; ?>">Rating:</label>
                                <select name="rating" id="rating<?php echo $x['productid']; ?>" class="form-control form-control-sm" required>
                                    <option value="">Select Rating</option>
                                    <option value="1">1 - ★☆☆☆☆</option>
                                    <option value="2">2 - ★★☆☆☆</option>
                                    <option value="3">3 - ★★★☆☆</option>
                                    <option value="4">4 - ★★★★☆</option>
                                    <option value="5">5 - ★★★★★</option>
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label for="review<?php echo $x['productid']; ?>">Your Review:</label>
                                <textarea name="review" id="review<?php echo $x['productid']; ?>" class="form-control form-control-sm" rows="2" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-submit btn-sm w-100">Submit Review</button>
                            <div class="reviewMsg"></div>
                        </form>
                    </div>

                    <!-- Latest 3 Reviews -->
                    <div class="mt-2 latest-reviews">
                        <?php
                        $revQry = "
                            SELECT r.reviewid, r.reviewtext AS review, r.rating, u.username
                            FROM tblreview r
                            JOIN tbluser u ON r.userid = u.userid
                            WHERE r.productid = ".(int)$x['productid']."
                            ORDER BY r.reviewid DESC
                            LIMIT 3
                        ";
                        $revRes = mysqli_query($con, $revQry);
                        if(mysqli_num_rows($revRes) == 0){
                            echo "<p class='text-muted'>No reviews yet.</p>";
                        } else {
                            while($rev = mysqli_fetch_assoc($revRes)):
                                $rRating = (float)$rev['rating'];
                                $rFull = floor($rRating);
                                $rHalf = ($rRating - $rFull >= 0.5);
                                $rEmpty = 5 - $rFull - ($rHalf ? 1 : 0);
                        ?>
                        <div class="review-card" id="reviewCard<?php echo $rev['reviewid']; ?>">
                            <strong class="text-theme"><?php echo htmlspecialchars($rev['username']); ?></strong>
                            <span class="rating">
                                <?php
                                for($i=0;$i<$rFull;$i++) echo "★";
                                if($rHalf) echo "⯪";
                                for($i=0;$i<$rEmpty;$i++) echo "<span class='empty'>★</span>";
                                ?>
                                (<?php echo $rRating; ?>/5)
                            </span>
                            <div class="review-text"><?php echo nl2br(htmlspecialchars($rev['review'])); ?></div>
                            <div class="mt-1">
                                <button class="btn btn-sm btn-warning edit-review-btn" data-rid="<?php echo $rev['reviewid']; ?>">Edit</button>
                                <button class="btn btn-sm btn-danger delete-review-btn" data-rid="<?php echo $rev['reviewid']; ?>">Delete</button>
                            </div>
                            <div class="edit-review-form mt-2" id="editForm<?php echo $rev['reviewid']; ?>" style="display:none;">
                                <textarea class="form-control mb-1 edit-review-text" rows="2"><?php echo htmlspecialchars($rev['review']); ?></textarea>
                                <select class="form-control mb-1 edit-review-rating">
                                    <?php for($i=1;$i<=5;$i++): ?>
                                        <option value="<?php echo $i; ?>" <?php if($i==$rRating) echo "selected"; ?>><?php echo $i; ?> Star<?php if($i>1) echo "s"; ?></option>
                                    <?php endfor; ?>
                                </select>
                                <button class="btn btn-sm btn-success save-review-btn" data-rid="<?php echo $rev['reviewid']; ?>">Save</button>
                            </div>
                        </div>
                        <?php endwhile; } ?>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- Pagination -->
    <div class="pagination text-center mt-4">
        <?php if($page > 1): ?>
            <a href="?page=<?php echo $page-1; ?>">&laquo; Prev</a>
        <?php endif; ?>
        <?php for($i=1;$i<=$totalPages;$i++): ?>
            <a href="?page=<?php echo $i; ?>" class="<?php echo ($i==$page ? 'active' : ''); ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
        <?php if($page < $totalPages): ?>
            <a href="?page=<?php echo $page+1; ?>">Next &raquo;</a>
        <?php endif; ?>
    </div>
</div>

<?php include "footer.php"; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // Add to Cart AJAX
    $(".add-to-cart").click(function(){
        var pid = $(this).data("pid");
        $.post("add_to_cart.php",{pid:pid},function(resp){
            $("#msg").html('<div class="alert alert-info">'+resp+'</div>');
            setTimeout(()=> $("#msg").html(''),3000);
        });
    });

    // Toggle review form
    $(".toggle-review").click(function(){
        var target = $(this).data("target");
        $("#"+target).slideToggle();
    });

    // Submit review
    $(".submit-review").submit(function(e){
        e.preventDefault();
        var form = $(this);
        $.post("submit_review.php",form.serialize(),function(resp){
            form.find(".reviewMsg").html('<div class="alert alert-info">'+resp+'</div>');
            form[0].reset();
            setTimeout(()=> form.find(".reviewMsg").html(''),2000);
        });
    });

    // Edit review toggle
    $(".edit-review-btn").click(function(){
        var rid = $(this).data("rid");
        $("#editForm"+rid).slideToggle();
    });

    // Save edited review
    $(".save-review-btn").click(function(){
        var rid = $(this).data("rid");
        var text = $("#editForm"+rid).find(".edit-review-text").val();
        var rating = $("#editForm"+rid).find(".edit-review-rating").val();
        $.post("edit_review.php",{rid:rid,review:text,rating:rating},function(resp){
            alert(resp);
            location.reload();
        });
    });

    // ✅ Delete review with success check and smooth removal
    $(".delete-review-btn").click(function(){
        if(!confirm("Are you sure you want to delete this review?")) return;
        var rid = $(this).data("rid");
        $.post("delete_review.php",{rid:rid},function(resp){
            resp = resp.trim();
            if(resp === "success"){
                $("#reviewCard"+rid).fadeOut(400,function(){
                    $(this).remove();
                });
            } else {
                alert(resp);
            }
        }).fail(function(xhr,status,error){
            alert("Error: "+error);
        });
    });
});
</script>
</body>
</html>
