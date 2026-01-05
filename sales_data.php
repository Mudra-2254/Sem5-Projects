<?php
include "conn.php";

// Group sales by month
$sql = "SELECT MONTH(date) as month, SUM(qty) as total
        FROM orders 
        GROUP BY MONTH(date)";
$result = mysqli_query($con, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
