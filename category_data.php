<?php
include "conn.php";

// Count perfumes by category
$sql = "SELECT c.categoryname, COUNT(p.productid) as total
        FROM tblpro p 
        JOIN tblcat c ON p.categoryid = c.categoryid
        GROUP BY c.categoryname";
$result = mysqli_query($con, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
