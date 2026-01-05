<?php
session_start();
include 'conn.php';

/* ---------------- TOTAL COUNTS ---------------- */
$total_users = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(DISTINCT username) AS total_users FROM tbluser"))['total_users'];
$total_products = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total_products FROM tblpro"))['total_products'];
$total_orders = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total_orders FROM tblorder"))['total_orders'];
$total_cart = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total_cart FROM tblcart"))['total_cart'];

$total_revenue = mysqli_fetch_assoc(mysqli_query($con, "SELECT SUM(od.qty * od.price) AS revenue FROM tblorderdetails od"))['revenue'];
$total_revenue = $total_revenue ?: 0;

/* ---------------- LAST 7 DAYS DATA ---------------- */
$daily_orders_query = "
SELECT DATE(o.orderdate) AS order_day,
COUNT(*) AS order_count,
SUM(od.qty * od.price) AS daily_revenue
FROM tblorder o
JOIN tblorderdetails od ON o.orderid = od.orderid
WHERE o.orderdate >= CURDATE() - INTERVAL 6 DAY
GROUP BY DATE(o.orderdate)
ORDER BY DATE(o.orderdate)";
$daily_orders_result = mysqli_query($con, $daily_orders_query);

$daily_orders = [];
$daily_revenue = [];
while ($row = mysqli_fetch_assoc($daily_orders_result)) {
    $daily_orders[$row['order_day']] = $row['order_count'];
    $daily_revenue[$row['order_day']] = $row['daily_revenue'];
}

$labels = [];
$order_data = [];
$revenue_data = [];
for ($i = 6; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("-$i days"));
    $labels[] = $day;
    $order_data[] = $daily_orders[$day] ?? 0;
    $revenue_data[] = $daily_revenue[$day] ?? 0;
}

/* ---------------- LATEST ORDERS ---------------- */
$latest_orders_result = mysqli_query($con, "
SELECT o.orderid, o.orderdate, u.username, p.title, od.qty, od.price 
FROM tblorder o
JOIN tblorderdetails od ON o.orderid = od.orderid
JOIN tbluser u ON o.userid = u.userid
JOIN tblpro p ON od.productid = p.productid
ORDER BY o.orderdate DESC
LIMIT 5");

/* ---------------- CATEGORY SALES ---------------- */
$category_sales_result = mysqli_query($con, "
SELECT c.categoryname, SUM(od.qty) AS total_qty
FROM tblorderdetails od
JOIN tblpro p ON od.productid = p.productid
JOIN tblcat c ON p.categoryid = c.categoryid
GROUP BY c.categoryid");

$cat_labels = [];
$cat_data = [];
while ($row = mysqli_fetch_assoc($category_sales_result)) {
    $cat_labels[] = $row['categoryname'];
    $cat_data[] = $row['total_qty'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Venera</title>

<link rel="stylesheet" href="Assets/bootstrap.min.css">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body { background:#F3F4F6; font-family:'Segoe UI'; margin:0; }
.main { margin-left:240px; padding:40px; }

/* ✅ SAME SIZE CARD SYSTEM */
.card-row {
    display:flex;
    gap:15px;
}
.fixed-card {
    flex:1;
    min-width:180px;
    color:white;
    border-radius:18px;
    text-align:center;
    padding:25px 10px;
    box-shadow:0 6px 15px rgba(0,0,0,0.2);
    transition:.3s;
}
.fixed-card:hover { transform:translateY(-6px); }

.users { background:#4f46e5; }
.products { background:#10b981; }
.orders { background:#f59e0b; }
.cart { background:#0284c7; }
.revenue { background:#dc2626; }

.icon { font-size:40px; margin-bottom:10px; }

canvas {
    background:white;
    padding:15px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
}

.table thead { background:#111827; color:white; }
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="main">

<h2 class="mb-4">Dashboard</h2>

<!-- ✅ EQUAL SIZE CARDS -->
<div class="card-row mb-4">

    <div class="fixed-card users">
        <span class="material-icons icon">person</span>
        <h5>Users</h5>
        <h3><?= $total_users ?></h3>
    </div>

    <div class="fixed-card products">
        <span class="material-icons icon">inventory</span>
        <h5>Products</h5>
        <h3><?= $total_products ?></h3>
    </div>

    <div class="fixed-card orders">
        <span class="material-icons icon">shopping_cart</span>
        <h5>Orders</h5>
        <h3><?= $total_orders ?></h3>
    </div>

    <div class="fixed-card cart">
        <span class="material-icons icon">shopping_bag</span>
        <h5>Cart</h5>
        <h3><?= $total_cart ?></h3>
    </div>

    <div class="fixed-card revenue">
        <span class="material-icons icon">paid</span>
        <h5>Revenue</h5>
        <h3>₹<?= number_format($total_revenue,2) ?></h3>
    </div>

</div>

<!-- ✅ BAR GRAPH + LINE GRAPH -->
<div class="row mb-4">
    <div class="col-md-6"><canvas id="barChart"></canvas></div>
    <div class="col-md-6"><canvas id="lineChart"></canvas></div>
</div>

<div class="row mb-4">
    <div class="col-md-6"><canvas id="categoryPieChart"></canvas></div>
</div>

<!-- ✅ LATEST ORDERS -->
<h4 class="mb-3">Latest Orders</h4>
<table class="table table-bordered">
<thead>
<tr>
<th>ID</th>
<th>Date</th>
<th>User</th>
<th>Product</th>
<th>Qty</th>
<th>Amount</th>
</tr>
</thead>
<tbody>
<?php while($o = mysqli_fetch_assoc($latest_orders_result)) { ?>
<tr>
<td><?= $o['orderid'] ?></td>
<td><?= $o['orderdate'] ?></td>
<td><?= $o['username'] ?></td>
<td><?= $o['title'] ?></td>
<td><?= $o['qty'] ?></td>
<td>₹<?= number_format($o['qty'] * $o['price'],2) ?></td>
</tr>
<?php } ?>
</tbody>
</table>

</div>

<script>
new Chart(barChart, {
    type:'bar',
    data:{ labels:['Users','Products','Orders','Cart','Revenue'],
    datasets:[{ data:[<?= "$total_users,$total_products,$total_orders,$total_cart,$total_revenue" ?>] }] }
});

new Chart(lineChart, {
    type:'line',
    data:{
        labels:[<?= "'" . implode("','",$labels) . "'" ?>],
        datasets:[
            { label:'Orders', data:[<?= implode(",",$order_data) ?>] },
            { label:'Revenue', data:[<?= implode(",",$revenue_data) ?>] }
        ]
    }
});

new Chart(categoryPieChart, {
    type:'pie',
    data:{
        labels:[<?= "'" . implode("','",$cat_labels) . "'" ?>],
        datasets:[{ data:[<?= implode(",",$cat_data) ?>] }]
    }
});
</script>

</body>
</html>









