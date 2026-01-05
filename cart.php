<?php
session_start();
include_once("conn.php");

// Dummy login (testing maate)
if (!isset($_SESSION['uid'])) {
    $_SESSION['uid'] = 1;
}
$uid = (int)$_SESSION['uid'];

// ==========================
// REMOVE ITEM
// ==========================
if (isset($_POST['remove']) && isset($_POST['cid'])) {
    $cid = (int)$_POST['cid'];
    mysqli_query($con, "DELETE FROM tblcart WHERE cartid=$cid AND userid=$uid");
}

// ==========================
// UPDATE QUANTITY
// ==========================
if (isset($_POST['update']) && isset($_POST['qty'])) {
    foreach ($_POST['qty'] as $cid => $qty) {
        $cid = (int)$cid;
        $qty = max(1, (int)$qty);
        mysqli_query($con, "UPDATE tblcart SET qty=$qty WHERE cartid=$cid AND userid=$uid");
    }
}

// ==========================
// FETCH CART ITEMS
// ==========================
$q = "SELECT c.cartid, c.qty, p.title, p.price, p.img 
      FROM tblcart c 
      JOIN tblpro p ON c.productid = p.productid 
      WHERE c.userid = $uid";
$res = mysqli_query($con, $q);

$total = 0;
$count = 0;
while ($row = mysqli_fetch_assoc($res)) {
    $total += $row['price'] * $row['qty'];
    $count += $row['qty'];
}
mysqli_data_seek($res, 0); // reset pointer for loop below

// ==========================
// EXTRAS: Gift Wrap + Coupons
// ==========================
$gift_wrap = isset($_POST['gift_wrap']) ? 50 : 0;
$discount_amount = 0;
$coupon_msg = "";
$discount = null;

if (isset($_POST['apply_coupon']) && !empty($_POST['coupon'])) {
    $coupon = strtoupper(trim($_POST['coupon']));
    if ($coupon == "NEW20") {
        $discount = "NEW20";
        $discount_amount = ($total * 20) / 100;
        $coupon_msg = "🎉 20% Discount Applied!";
    } elseif ($coupon == "FREESHIP") {
        $discount = "FREESHIP";
        $coupon_msg = "🚚 Free Shipping Applied!";
        // Example: shipping removed, we don’t add shipping cost
    } elseif ($coupon == "SAVE50") {
        $discount = "SAVE50";
        $discount_amount = 50;
        $coupon_msg = "💰 Flat Rs. 50 Off!";
    } elseif ($coupon == "BUY1GET1") {
        $discount = "BUY1GET1";
        $coupon_msg = "🔥 Buy 1 Get 1 Applied! (Extra perfume will be added)";
    } else {
        $coupon_msg = "❌ Invalid Coupon!";
    }
}

// ==========================
// FINAL TOTAL
// ==========================
$grand_total = $total + $gift_wrap - $discount_amount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "topscript.php"; ?>
    <style>
        .btn-theme { background-color: #007bff; color:#fff; }
        .btn-theme:hover { background-color: #0056b3; color:#fff; }
        .table-theme { background-color:#007bff; }
    </style>
</head>
<body class="container-fluid bg-light text-dark">

<?php include "nav.php"; ?>

<div class="container mt-4">
    <h1 class="text-center text-theme mb-4">🛒 Your Cart</h1>

    <form method="post">
        <table class="table table-bordered table-striped">
            <thead class="table-theme text-light">
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($count == 0) { ?>
                <tr>
                    <td colspan="6" class="text-center text-danger">
                        🚫 No items in cart.
                    </td>
                </tr>
            <?php } else {
                while($row = mysqli_fetch_assoc($res)) {
                    $sub = $row['price'] * $row['qty'];
            ?>
                <tr>
                    <td><img src="images/<?= htmlspecialchars($row['img']) ?>" width="60"></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td>Rs. <?= $row['price'] ?></td>
                    <td>
                        <input type="number" name="qty[<?= $row['cartid'] ?>]" 
                               value="<?= $row['qty'] ?>" 
                               class="form-control" style="width:80px;">
                    </td>
                    <td>Rs. <?= $sub ?></td>
                    <td>
                        <button type="submit" name="remove" value="1" class="btn btn-sm btn-danger"
                                onclick="this.form.cid.value='<?= $row['cartid'] ?>'">
                            Remove
                        </button>
                    </td>
                </tr>
            <?php } } ?>
            </tbody>
        </table>

        <?php if ($count > 0): ?>
            <!-- 🎁 Gift Wrap + Coupons Section -->
            <div class="p-3 border rounded bg-white mb-3">
                <h5>🎁 Extra Options</h5>
                <label>
                    <input type="checkbox" name="gift_wrap" value="1" <?= $gift_wrap ? "checked" : "" ?>>
                    Add Gift Wrapping (Rs. 50)
                </label>
                <br>
                <label class="mt-2">💸 Select Coupon:</label>
                <select name="coupon" class="form-control d-inline-block" style="width:220px;">
                    <option value="">-- Select Coupon --</option>
                    <option value="NEW20" <?= ($discount=="NEW20")?"selected":""; ?>>NEW20 - 20% Off</option>
                    <option value="FREESHIP" <?= ($discount=="FREESHIP")?"selected":""; ?>>FREESHIP - Free Shipping</option>
                    <option value="SAVE50" <?= ($discount=="SAVE50")?"selected":""; ?>>SAVE50 - Flat Rs. 50 Off</option>
                    <option value="BUY1GET1" <?= ($discount=="BUY1GET1")?"selected":""; ?>>BUY1GET1 - Buy 1 Get 1</option>
                </select>
                <button type="submit" name="apply_coupon" class="btn btn-sm btn-primary">Apply</button>
                <?php if ($coupon_msg): ?>
                    <p class="mt-2"><?= $coupon_msg ?></p>
                <?php endif; ?>
            </div>

            <!-- 🧮 Totals -->
            <div class="p-3 border rounded bg-white">
                <h4>Summary</h4>
                <p>Subtotal: Rs. <?= $total ?></p>
                <?php if ($gift_wrap): ?>
                    <p>🎁 Gift Wrap: Rs. 50</p>
                <?php endif; ?>
                <?php if ($discount_amount > 0): ?>
                    <p>💸 Discount: - Rs. <?= $discount_amount ?></p>
                <?php endif; ?>
                <h4>Grand Total: Rs. <?= max(0, $grand_total) ?></h4>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <input type="hidden" name="cid" value="">
                    <button type="submit" name="update" class="btn btn-theme">Update Cart</button>
                </div>
                <a href="placeorder.php" class="btn btn-success">Place Order</a>
            </div>
        <?php endif; ?>
    </form>
</div>

<?php include "footer.php"; ?>
</body>
</html>


















