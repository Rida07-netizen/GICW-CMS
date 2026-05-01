<?php
include "config.php";

/* =======================
   SHOW / HIDE HANDLER
======================= */
if(isset($_GET['id']) && isset($_GET['status'])){
    $marit_id = (int)$_GET['id'];
    $status   = (int)$_GET['status'];

    $update = "UPDATE maritlist 
               SET status = $status 
               WHERE marit_id = $marit_id";

    mysqli_query($conn, $update);

    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    header("Location: maritlist.php?page=".$page);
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
/* =======================
   PAGINATION
======================= */
$limit  = 5;
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

/* =======================
   FETCH DATA
======================= */
if($_SESSION["user_role"] == '1'){   // ADMIN
    $sql = "SELECT maritlist.*, 
                   MaritList_category.MaritList_Category_name AS category_name,
                   user.username
            FROM maritlist
            LEFT JOIN MaritList_category 
              ON maritlist.category = MaritList_category.maritLis_category_id
            LEFT JOIN user 
              ON maritlist.author = user.user_id
            ORDER BY maritlist.marit_id DESC
            LIMIT $offset,$limit";
} else {                              // NORMAL USER
    $uid = (int)$_SESSION['user_id'];
    $sql = "SELECT maritlist.*, 
                   MaritList_category.MaritList_Category_name AS category_name,
                   user.username
            FROM maritlist
            LEFT JOIN MaritList_category 
              ON maritlist.category = MaritList_category.maritLis_category_id
            LEFT JOIN user 
              ON maritlist.author = user.user_id
            WHERE maritlist.author = $uid
            ORDER BY maritlist.marit_id DESC
            LIMIT $offset,$limit";
}

$result = mysqli_query($conn,$sql) or die("Query Failed");

if(mysqli_num_rows($result) > 0){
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
<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?= $row['marit_id']; ?></td>
    <td><?= $row['title']; ?></td>
    <td><?= $row['category_name']; ?></td>
    <td><?= $row['date']; ?></td>
    <td><?= $row['username']; ?></td>

    <!-- STATUS COLUMN -->
    <td>
        <?php if($row['status'] == 1){ ?>
            <a href="maritlist.php?id=<?= $row['marit_id']; ?>&status=0&page=<?= $page; ?>"
               style="color:red;font-weight:bold;">HIDE</a>
        <?php } else { ?>
            <a href="maritlist.php?id=<?= $row['marit_id']; ?>&status=1&page=<?= $page; ?>"
               style="color:green;font-weight:bold;">SHOW</a>
        <?php } ?>
    </td>

    <td>
        <a href="update-maritlist.php?id=<?= $row['marit_id']; ?>">
            <i class="fa fa-edit"></i>
        </a>
    </td>

    <td>
        <a href="delete-maritlist.php?id=<?= $row['marit_id']; ?>&catid=<?= $row['category']; ?>">
            <i class="fa fa-trash-o"></i>
        </a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

<?php } else { echo "<h3>No Record Found</h3>"; } ?>

<?php
/* =======================
   PAGINATION LINKS
======================= */
if($_SESSION["user_role"] == '1'){
    $count_sql = "SELECT marit_id FROM maritlist";
} else {
    $uid = (int)$_SESSION['user_id'];
    $count_sql = "SELECT marit_id FROM maritlist WHERE author = $uid";
}

$total  = mysqli_num_rows(mysqli_query($conn,$count_sql));
$pages  = ceil($total / $limit);

if($pages > 1){
    echo '<ul class="pagination admin-pagination">';
    for($i=1; $i<=$pages; $i++){
        $active = ($i == $page) ? 'active' : '';
        echo '<li class="'.$active.'"><a href="maritlist.php?page='.$i.'">'.$i.'</a></li>';
    }
    echo '</ul>';
}
?>

</div>
</div>
</div>
</div>

<?php include "footer.php"; ?>
