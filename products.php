<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("conn.php");

$currentPage = basename($_SERVER['PHP_SELF']); // active sidebar link

// SweetAlert messages
$message = "";
$messageType = "";

// Insert product
if (isset($_REQUEST['btnadd'])) {
    $title = $_REQUEST['txttitle'];
    $mrp = $_REQUEST['txtmrp'];
    $price = $_REQUEST['txtp'];
    $desc = $_REQUEST['txtdes'];
    $catid = $_REQUEST['txtcid'];

    $image = $_FILES['fup']['name'];
    $tmp_name = $_FILES['fup']['tmp_name'];

    if ($image != "") {
        copy($tmp_name, 'images/' . $image) or die("Cannot insert image");
        mysqli_query($con, "INSERT INTO tblpro (title,mrp,price,categoryid,des,img) VALUES('$title','$mrp','$price','$catid','$desc','$image')") or die("Cannot insert into database");
        $message = "Product inserted successfully!";
        $messageType = "success";
    } else {
        $message = "Please select an image to insert!";
        $messageType = "error";
    }
}

// Update product
if (isset($_REQUEST['btnupd'])) {
    $pid = $_REQUEST['txtpid'];
    $title = $_REQUEST['txttitle'];
    $mrp = $_REQUEST['txtmrp'];
    $price = $_REQUEST['txtp'];
    $desc = $_REQUEST['txtdes'];
    $catid = $_REQUEST['txtcid'];
    $image = $_FILES['fup']['name'];
    $tmp_name = $_FILES['fup']['tmp_name'];

    if ($image != "") {
        copy($tmp_name, 'images/' . $image) or die("Cannot update image");
        mysqli_query($con, "UPDATE tblpro SET title='$title', mrp='$mrp', price='$price', categoryid='$catid', des='$desc', img='$image' WHERE productid='$pid'") or die("Cannot update product");
    } else {
        mysqli_query($con, "UPDATE tblpro SET title='$title', mrp='$mrp', price='$price', categoryid='$catid', des='$desc' WHERE productid='$pid'") or die("Cannot update product");
    }
    $message = "Product updated successfully!";
    $messageType = "success";
}

// Delete product
if (isset($_REQUEST['btndel'])) {
    $pid = $_REQUEST['txtpid'];
    mysqli_query($con, "DELETE FROM tblpro WHERE productid='$pid'") or die("Cannot delete product");
    $message = "Product deleted successfully!";
    $messageType = "success";
}

// Fetch all products with category
$qry = mysqli_query($con, "SELECT * FROM tblpro p JOIN tblcat c ON p.categoryid=c.categoryid");
$cat = mysqli_query($con, "SELECT * FROM tblcat");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Product</title>
<link rel="stylesheet" href="assets/bootstrap.min.css">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* Layout */
.content {
    margin-left: 220px;
    margin-top: 60px;
    padding: 20px;
    background: #F9FAFB;
    min-height: 100vh;
}

/* Form */
form {
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Buttons */
.btn-dark:hover {
    background-color: #a68ac7;
    transform: scale(1.05);
}

/* Table Styling */
.table-responsive {
    margin-top: 20px;
}

table th, table td {
    vertical-align: middle;
    text-align: center;
    padding: 12px 8px;
}

table tr:hover {
    background-color: rgba(179,156,208,0.1);
    transition: 0.3s;
}

.table-responsive table {
    border-radius: 12px;
    overflow: hidden;
}

table img {
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<?php include_once("sidebar.php"); ?>
<?php include_once("header.php"); ?>

<div class="content">
    <!-- Form -->
    <form class="border p-4 mt-3 bg-white rounded shadow-sm" method="post" enctype="multipart/form-data">
        <h1 class="text-center">Products</h1>
        <div class="mb-3">
            <label class="fs-5">Product ID:</label>
            <input type="text" class="form-control" name="txtpid" readonly>
        </div>
        <div class="mb-3">
            <label class="fs-5">Title:</label>
            <input type="text" class="form-control" name="txttitle">
        </div>
        <div class="mb-3">
            <label class="fs-5">MRP:</label>
            <input type="text" class="form-control" name="txtmrp">
        </div>
        <div class="mb-3">
            <label class="fs-5">Price:</label>
            <input type="text" class="form-control" name="txtp">
        </div>
        <div class="mb-3">
            <label class="fs-5">Category:</label>
            <select name="txtcid" class="form-control">
                <?php while ($c = mysqli_fetch_array($cat)) { ?>
                    <option value="<?= $c['categoryid'] ?>"><?= $c['categoryname'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="fs-5">Description:</label>
            <input type="text" class="form-control" name="txtdes">
        </div>
        <div class="mb-3">
            <label class="fs-5">Image:</label>
            <input type="file" class="form-control" name="fup">
        </div>
        <div class="d-flex justify-content-evenly">
            <input type="submit" value="INSERT" class="w-25 btn btn-dark" name="btnadd">
            <input type="submit" value="UPDATE" class="w-25 btn btn-dark" name="btnupd">
            <input type="submit" value="DELETE" class="w-25 btn btn-dark" name="btndel">
        </div>
    </form>

    <!-- Products Table -->
    <h1 class="text-center my-3" style="color:#b39cd0;">Products List</h1>
    <div class="table-responsive shadow-sm rounded bg-white p-3">
    <table class="table table-bordered table-striped table-hover mb-0">
        <tr style="background:#b39cd0; color:#fff;">
            <th>ID</th>
            <th>Title</th>
            <th>MRP</th>
            <th>Price</th>
            <th>Category</th>
            <th>Description</th>
            <th>Image</th>
        </tr>
        <?php while ($x = mysqli_fetch_array($qry)) { ?>
        <tr>
            <td class="align-middle text-center p-2"><?= $x['productid'] ?></td>
            <td class="align-middle text-center p-2"><?= $x['title'] ?></td>
            <td class="align-middle text-center p-2"><?= $x['mrp'] ?></td>
            <td class="align-middle text-center p-2"><?= $x['price'] ?></td>
            <td class="align-middle text-center p-2" data-catid="<?= $x['categoryid'] ?>"><?= $x['categoryname'] ?></td>
            <td class="align-middle text-center p-2"><?= $x['des'] ?></td>
            <td class="align-middle text-center p-2"><img src="images/<?= $x['img'] ?>" height="70"></td>
        </tr>
        <?php } ?>
    </table>
    </div>

    <?php include_once('footer.php'); ?>
</div>

<script src="assets/bootstrap.bundle.min.js"></script>

<!-- Autofill form -->
<script>
document.querySelectorAll('table tr').forEach(row => {
    row.addEventListener('click', function() {
        const cells = this.querySelectorAll('td');
        if (cells.length > 0) {
            document.querySelector('input[name="txtpid"]').value = cells[0].innerText.trim();
            document.querySelector('input[name="txttitle"]').value = cells[1].innerText.trim();
            document.querySelector('input[name="txtmrp"]').value = cells[2].innerText.trim();
            document.querySelector('input[name="txtp"]').value = cells[3].innerText.trim();
            document.querySelector('input[name="txtdes"]').value = cells[5].innerText.trim();

            let categorySelect = document.querySelector('select[name="txtcid"]');
            let categoryId = cells[4].getAttribute("data-catid");
            for (let option of categorySelect.options) {
                if (option.value === categoryId) {
                    option.selected = true;
                    break;
                }
            }
        }
    });
});

// SweetAlert popup
<?php if(!empty($message)) { ?>
Swal.fire({
    icon: '<?= $messageType ?>',
    title: '<?= $message ?>',
    timer: 2000,
    showConfirmButton: false
});
<?php } ?>
</script>

</body>
</html>







