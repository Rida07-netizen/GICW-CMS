<?php
include('../main_header.php');  // Header
include 'config.php';          // DB connection
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-10">
            <h1 class="admin-heading">Graduation Scheme Of Study</h1>
        </div>
        <div class="col-md-2 text-end">
            <a class="btn btn-primary" href="add_graduation_schemeofstudy.php">Add New</a>
        </div>

        <div class="col-md-12 mt-4">
            <?php
            $limit = 10; // records per page
            $page = isset($_GET['page']) ? $_GET['page'] : 1;
            $offset = ($page - 1) * $limit;

            // Fetch all records with department name
            $sql = "
                SELECT g.id, d.department_name, g.outline, g.roadmap, g.status
                FROM schemeofstudy_graduation g
                INNER JOIN department d ON d.department_id = g.department_id
                ORDER BY g.id DESC
                LIMIT {$offset}, {$limit}
            ";

            $result = mysqli_query($conn, $sql);
            if(mysqli_num_rows($result) > 0){
            ?>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Department</th>
                        <th>Outline</th>
                        <th>Road Map</th>
                        <th>Actions</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = $offset + 1;
                    while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                        <td><?php echo $counter; ?></td>
                        <td><?php echo $row['department_name']; ?></td>
                        <td>
                            <a href='pdf/<?php echo $row['outline']; ?>' target='_blank'>
                                <img src='pdf/pdf_icon.png' style='width:30px;height:30px;' title='View Outline'>
                            </a>
                        </td>
                        <td>
                            <a href='pdf/<?php echo $row['roadmap']; ?>' target='_blank'>
                                <img src='pdf/pdf_icon.png' style='width:30px;height:30px;' title='View Roadmap'>
                            </a>
                        </td>
                        <td>
                            <a href='delete_graduation_schemeofstudy.php?id=<?php echo $row['id']; ?>' onclick='return confirm("Are you sure you want to delete?")'>
                                <span class='fa fa-trash text-danger'></span>
                            </a>
                        </td>
                        <td>
                            <?php if($row['status'] == 1){ ?>
                                <a href="toggle_status.php?id=<?php echo $row['id']; ?>&status=0" style="color:green; font-weight:bold;">SHOW</a>
                            <?php } else { ?>
                                <a href="toggle_status.php?id=<?php echo $row['id']; ?>&status=1" style="color:red; font-weight:bold;">HIDE</a>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php
                    $counter++;
                    } // end while
                    ?>
                </tbody>
            </table>
            <?php
            } else {
                echo "<h3 class='text-center'>No Records Found.</h3>";
            }

            // Pagination
            $sql_total = "SELECT COUNT(*) as total FROM schemeofstudy_graduation";
            $res_total = mysqli_query($conn, $sql_total);
            $row_total = mysqli_fetch_assoc($res_total);
            $total_records = $row_total['total'];
            $total_page = ceil($total_records / $limit);

            if($total_page > 1){
                echo "<ul class='pagination admin-pagination'>";
                if($page > 1){
                    echo '<li><a href="graduation_schemeofstudy.php?page='.($page-1).'">Prev</a></li>';
                }

                for($i=1; $i<=$total_page; $i++){
                    $active = ($i == $page) ? "active" : "";
                    echo '<li class="'.$active.'"><a href="graduation_schemeofstudy.php?page='.$i.'">'.$i.'</a></li>';
                }

                if($page < $total_page){
                    echo '<li><a href="graduation_schemeofstudy.php?page='.($page+1).'">Next</a></li>';
                }
                echo "</ul>";
            }
            ?>
        </div>
    </div>
</div>

<?php include('../footer.php'); ?>
