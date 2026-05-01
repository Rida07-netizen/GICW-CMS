<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">Faculty Members</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add_fucalty_data.php">Add Data</a>
            </div>
            <div class="col-md-12">
                <table class="content-table">
<?php
include "config.php";

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$sql = "SELECT facultyprofiles.*, department.department_name 
        FROM facultyprofiles 
        INNER JOIN department ON department.department_id = facultyprofiles.department_id
        ORDER BY facultyprofiles.id DESC
        LIMIT {$offset}, {$limit}";

$result = mysqli_query($conn, $sql) or die("Query Failed.");
if(mysqli_num_rows($result) > 0){
?>
                    <thead>
                        <tr>
                            <th>Dept.</th>
                            <th>Name</th>
                            <th>Education</th>
                            <th>Designation</th>
                            <th>E-Mail</th> <th>Image</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Fax</th>
                            <th>Journals</th>
                            <th>Conferences</th>
                            <th>Status</th>
                            <th>Delete</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
while($row = mysqli_fetch_assoc($result)){
    $status = isset($row['status']) ? $row['status'] : 'show';
?>
                        <tr>
                            <td><?php echo $row['department_name']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['last_education']; ?></td>
                            <td><?php echo $row['designation']; ?></td>
                            <td><?php echo $row['email_id']; ?></td>
                            <td>
                                <img style="width:50px; height:50px; object-fit:cover;" src="upload/faculty/<?php echo $row['image']; ?>">
                            </td>
                            <td><?php echo $row['address']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td><?php echo $row['fax']; ?></td>
                            <td><?php echo $row['journals']; ?></td>
                            <td><?php echo $row['conferences']; ?></td>
                            
                            <td>
                                <?php if($status == 'show'){ ?>
                                    <a href="toggle_faculty_status.php?id=<?php echo $row['id']; ?>&status=hide" style="color:green;font-weight:bold;">SHOW</a>
                                <?php } else { ?>
                                    <a href="toggle_faculty_status.php?id=<?php echo $row['id']; ?>&status=show" style="color:red;font-weight:bold;">HIDE</a>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="delete_fucalty_member.php?id=<?php echo $row['id']; ?>"><i class='fa fa-trash-o'></i></a>
                            </td>
                            <td>
                                <a href="update_faculty_data.php?id=<?php echo $row['id']; ?>"><i class='fa fa-edit'></i></a>
                            </td>
                        </tr>
<?php } ?>
                    </tbody>
                </table>
<?php
} else {
    echo "<h3>No Faculty Found.</h3>";
}

// Pagination logic remains same...
$sql1 = "SELECT * FROM facultyprofiles";
$result1 = mysqli_query($conn, $sql1) or die("Query Failed.");
if(mysqli_num_rows($result1) > 0){
    $total_records = mysqli_num_rows($result1);
    $total_page = ceil($total_records / $limit);

    echo "<ul class='pagination admin-pagination'>";
    if($page > 1){
        echo '<li><a href="get_fucalty_data.php?page='.($page - 1).'">Prev</a></li>';
    }
    for($i = 1; $i <= $total_page; $i++){
        $active = ($i == $page) ? "active" : "";
        echo '<li class="'.$active.'"><a href="get_fucalty_data.php?page='.$i.'">'.$i.'</a></li>';
    }
    if($total_page > $page){
        echo '<li><a href="get_fucalty_data.php?page='.($page + 1).'">Next</a></li>';
    }
    echo "</ul>";
}
?>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>