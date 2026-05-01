<?php
session_start();
include "config.php";

/* =======================
   SHOW / HIDE HANDLER
======================= */
if (isset($_GET['id']) && isset($_GET['status'])) {

    $id     = (int)$_GET['id'];
    $status = (int)$_GET['status'];

    mysqli_query(
        $conn,
        "UPDATE maritlist SET status='$status' WHERE Marit_id='$id'"
    );

    header("Location: MaritList.php");
    exit;
}

include "header.php";
?>

<div id="admin-content">
<div class="container">
<div class="row">

<div class="col-md-10">
    <h1 class="admin-heading">All Merit List</h1>
</div>
<div class="col-md-2">
    <a class="add-new" href="add-MaritList.php">Add Merit List</a>
</div>

<div class="col-md-12">
<table class="content-table">

<?php
$sql = "SELECT 
            maritlist.Marit_id AS marit_id,
            maritlist.title,
            maritlist.date,
            maritlist.status,
            maritlist.category,
            MaritList_category.MaritList_Category_name AS category_name,
            user.username
        FROM maritlist
        LEFT JOIN MaritList_category 
            ON maritlist.category = MaritList_category.maritLis_category_id
        LEFT JOIN user 
            ON maritlist.author = user.user_id
        ORDER BY maritlist.Marit_id DESC";

$result = mysqli_query($conn, $sql) or die("Query Failed");

if (mysqli_num_rows($result) > 0) {
?>

<thead>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Category</th>
    <th>Date</th>
    <th>Author</th>
    <th>Status</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>
</thead>

<tbody>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>

<td><?= $row['marit_id']; ?></td>
<td><?= $row['title']; ?></td>
<td><?= $row['category_name']; ?></td>
<td><?= $row['date']; ?></td>
<td><?= $row['username']; ?></td>

<!-- STATUS -->
<td>
<?php if ($row['status'] == 1) { ?>
    <a href="MaritList.php?id=<?= $row['marit_id']; ?>&status=0"
       style="color:red;font-weight:bold;">HIDE</a>
<?php } else { ?>
    <a href="MaritList.php?id=<?= $row['marit_id']; ?>&status=1"
       style="color:green;font-weight:bold;">SHOW</a>
<?php } ?>
</td>

<td>
    <a href="update-maritlist.php?id=<?= $row['marit_id']; ?>">
        <i class="fa fa-edit"></i>
    </a>
</td>

<td>
    <a href="delete-maritlist.php?id=<?= $row['marit_id']; ?>&catid=<?= $row['category']; ?>"
       onclick="return confirm('Are you sure?')">
        <i class="fa fa-trash"></i>
    </a>
</td>

</tr>
<?php } ?>
</tbody>

</table>

<?php } else { echo "<h3>No Record Found</h3>"; } ?>

</div>
</div>
</div>
</div>

<?php include "footer.php"; ?>
