<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">Annual Syllabus F.A/F.Sc</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-AnnualSyllbus.php">Add Syllabus</a>
            </div>
            <div class="col-md-12">
                <table class="content-table">
<?php
include "config.php"; // Ensure DB connection
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch Annual Syllabus with pagination
$sql = "SELECT * FROM AnnualSyllbus ORDER BY id DESC LIMIT {$offset}, {$limit}";
$result = mysqli_query($conn, $sql) or die("Query Failed: " . mysqli_error($conn));

if(mysqli_num_rows($result) > 0){
?>
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
while($row = mysqli_fetch_assoc($result)){
    $status = isset($row['status']) ? $row['status'] : 'hide';
?>
                        <tr>
                            <td class='id'><?php echo $row['id']; ?></td>
                            <td><?php echo $row['Title']; ?></td>
                            <td><?php echo $row['date']; ?></td>
                            <td>
                                <?php if($status == 'show'){ ?>
                                    <a href="toggle-AnnualSyllbus.php?id=<?php echo $row['id']; ?>&status=hide" 
                                       style="color:green;font-weight:bold;">SHOW</a>
                                <?php } else { ?>
                                    <a href="toggle-AnnualSyllbus.php?id=<?php echo $row['id']; ?>&status=show" 
                                       style="color:red;font-weight:bold;">HIDE</a>
                                <?php } ?>
                            </td>
                            <td class='edit'><a href='Update-AnnualSyllbus.php?id=<?php echo $row['id']; ?>'><i class='fa fa-edit'></i></a></td>
                            <td class='delete'><a href='delete-AnnualSyllbus.php?id=<?php echo $row['id']; ?>'><i class='fa fa-trash-o'></i></a></td>
                        </tr>
<?php } ?>
                    </tbody>
                </table>
<?php
} else {
    echo "<h3>No Record Found.</h3>";
}

// Pagination
$sql1 = "SELECT COUNT(*) AS total FROM AnnualSyllbus";
$result1 = mysqli_query($conn, $sql1) or die("Query Failed: " . mysqli_error($conn));
$row1 = mysqli_fetch_assoc($result1);
$total_records = $row1['total'];
$total_page = ceil($total_records / $limit);

if($total_page > 1){
    echo "<ul class='pagination admin-pagination'>";
    if($page > 1){
        echo '<li><a href="AnnualSyllbus.php?page='.($page - 1).'">Prev</a></li>';
    }

    for($i = 1; $i <= $total_page; $i++){
        $active = ($i == $page) ? "active" : "";
        echo '<li class="'.$active.'"><a href="AnnualSyllbus.php?page='.$i.'">'.$i.'</a></li>';
    }

    if($page < $total_page){
        echo '<li><a href="AnnualSyllbus.php?page='.($page + 1).'">Next</a></li>';
    }
    echo "</ul>";
}
?>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
