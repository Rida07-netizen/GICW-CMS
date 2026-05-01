<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">

            <div class="col-md-10">
                <h1 class="admin-heading">All Prospectus</h1>
            </div>

            <div class="col-md-2">
                <a class="add-new" href="add-prospectus.php">Add Prospectus</a>
            </div>

            <div class="col-md-12">
                <table class="content-table">
<?php
include "config.php";

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM prospectus ORDER BY id DESC LIMIT $offset, $limit";
$result = mysqli_query($conn, $sql) or die("Query Failed");

if(mysqli_num_rows($result) > 0){
?>
<thead>
<tr>
    <th>S.No</th>
    <th>Year</th>
    <th>Date</th>
    <th>Status</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>
</thead>
<tbody>
<?php
$sn = $offset + 1;
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $sn++; ?></td>
    <td><?php echo htmlspecialchars($row['year']); ?></td>
    <td><?php echo htmlspecialchars($row['date']); ?></td>

    <!-- STATUS -->
    <td>
        <?php if($row['status'] == 'show'){ ?>
            <a href="toggle-prospectus.php?id=<?php echo $row['id']; ?>&status=hide"
               style="color:green; font-weight:bold;">SHOW</a>
        <?php } else { ?>
            <a href="toggle-prospectus.php?id=<?php echo $row['id']; ?>&status=show"
               style="color:red; font-weight:bold;">HIDE</a>
        <?php } ?>
    </td>

    <td>
        <a href="update-prospectus.php?id=<?php echo $row['id']; ?>">
            <i class="fa fa-edit"></i>
        </a>
    </td>

    <td>
        <a href="delete-prospectus.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure?');">
            <i class="fa fa-trash-o"></i>
        </a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

<?php
}else{
    echo "<h3>No Record Found</h3>";
}

/* Pagination */
$sql1 = "SELECT COUNT(id) AS total FROM prospectus";
$result1 = mysqli_query($conn, $sql1);
$row1 = mysqli_fetch_assoc($result1);
$total_page = ceil($row1['total'] / $limit);

echo '<ul class="pagination admin-pagination">';
if($page > 1){
    echo '<li><a href="prospectus.php?page='.($page-1).'">Prev</a></li>';
}

for($i=1; $i<=$total_page; $i++){
    $active = ($i == $page) ? "active" : "";
    echo '<li class="'.$active.'"><a href="prospectus.php?page='.$i.'">'.$i.'</a></li>';
}

if($page < $total_page){
    echo '<li><a href="prospectus.php?page='.($page+1).'">Next</a></li>';
}
echo '</ul>';
?>

            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
