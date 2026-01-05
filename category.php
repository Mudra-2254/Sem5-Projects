<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("conn.php");

$alertType = "";
$alertMsg  = "";

// ✅ INSERT CATEGORY
if (isset($_POST['btnadd'])) {
    $catname = trim($_POST['txtcatname']);
    if (!empty($catname)) {
        if (mysqli_query($con, "INSERT INTO tblcat (categoryname) VALUES ('$catname')")) {
            $alertType = "success";
            $alertMsg  = "Category Added Successfully!";
        } else {
            $alertType = "error";
            $alertMsg  = "Failed To Add Category!";
        }
    }
}

// ✅ UPDATE CATEGORY
if (isset($_POST['btnupd'])) {
    $catid   = intval($_POST['txtcatid']);
    $catname = trim($_POST['txtcatname']);

    if (!empty($catid) && !empty($catname)) {
        if (mysqli_query($con, "UPDATE tblcat SET categoryname='$catname' WHERE categoryid='$catid'")) {
            $alertType = "success";
            $alertMsg  = "Category Updated Successfully!";
        } else {
            $alertType = "error";
            $alertMsg  = "Update Failed!";
        }
    }
}

// ✅ DELETE CATEGORY
if (isset($_POST['btndel'])) {
    $catid = intval($_POST['txtcatid']);
    if (!empty($catid)) {
        if (mysqli_query($con, "DELETE FROM tblcat WHERE categoryid='$catid'")) {
            $alertType = "success";
            $alertMsg  = "Category Deleted Successfully!";
        } else {
            $alertType = "error";
            $alertMsg  = "Delete Failed!";
        }
    }
}

// ✅ FETCH CATEGORIES
$qry = mysqli_query($con, "SELECT * FROM tblcat ORDER BY categoryid ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Category - Venera</title>

<link rel="stylesheet" href="assets/bootstrap.min.css">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body {
    background-color:#F3F4F6;
    font-family:'Segoe UI', sans-serif;
    margin:0;
}

/* ✅ SAME AS DASHBOARD */
.main {
    margin-left: 240px;
    padding: 40px;
}

.card {
    border-radius:18px;
    box-shadow:0 5px 12px rgba(0,0,0,0.15);
}

.form-control { border-radius:10px; }
.btn { border-radius:10px; font-weight:600; }

.table thead {
    background:#111827;
    color:#fff;
}
</style>
</head>

<body>

<!-- ✅ COMMON SIDEBAR -->
<?php include "sidebar.php"; ?>

<!-- ✅ MAIN CONTENT -->
<div class="main">

<h2 class="mb-4">Manage Categories</h2>

<div class="row">
    <div class="col-md-6">
        <div class="card p-4 mb-4">

            <form method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Category ID (For Update/Delete)</label>
                    <input type="text" class="form-control" name="txtcatid" placeholder="Enter Category ID">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Category Name</label>
                    <input type="text" class="form-control" name="txtcatname" required placeholder="Enter Category Name">
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success w-25" name="btnadd">INSERT</button>
                    <button type="submit" class="btn btn-primary w-25" name="btnupd">UPDATE</button>
                    <button type="submit" class="btn btn-danger w-25" name="btndel" onclick="return confirmDelete()">DELETE</button>
                </div>
            </form>

        </div>
    </div>
</div>

<h4 class="mt-4 mb-3">Category List</h4>

<div class="card p-3">
<div class="table-responsive">
<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>Category ID</th>
            <th>Category Name</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($qry)) { ?>
        <tr>
            <td><?= $row['categoryid']; ?></td>
            <td><?= htmlspecialchars($row['categoryname']); ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
</div>

</div>

<!-- ✅ SWEETALERT POPUP -->
<?php if (!empty($alertType)) { ?>
<script>
Swal.fire({
    icon: "<?= $alertType ?>",
    title: "<?= $alertMsg ?>",
    showConfirmButton: true
});
</script>
<?php } ?>

<script>
function confirmDelete() {
    return confirm("Are you sure you want to delete this category?");
}
</script>

<script src="assets/bootstrap.bundle.min.js"></script>
</body>
</html>











