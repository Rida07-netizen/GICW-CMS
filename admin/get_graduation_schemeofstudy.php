<?php include "header.php"; ?>

<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">Graduate Scheme Of Study</h1>
            </div>

            <div class="col-md-2">
                <a class="add-new" href="add_graduation_schemeofstudy.php">Add Data</a>
            </div>

            <div class="col-md-12">
                <?php
                include "connect.php";

                $sql = "
                    SELECT 
                        schemeofstudy_graduation.id AS scheme_id,
                        department.department_name,
                        schemeofstudy_graduation.roadmap,
                        schemeofstudy_graduation.status
                    FROM schemeofstudy_graduation
                    INNER JOIN department 
                        ON department.department_id = schemeofstudy_graduation.department_id
                    ORDER BY schemeofstudy_graduation.id DESC
                ";

                $result = mysqli_query($conn, $sql);

                if(mysqli_num_rows($result) > 0){
                ?>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Department Name</th>
                            <th>Road Map</th>
                            <th>Status</th>
                            <th>Delete</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)){ ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['department_name']); ?></td>

                            <td>
                                <a href="pdf/<?php echo $row['roadmap']; ?>" target="_blank">
                                    View Road Map
                                </a>
                            </td>

                            <td>
                                <?php if($row['status'] == 1){ ?>
                                    <a href="toggle_status_graduation_scheme.php?id=<?php echo $row['scheme_id']; ?>&status=0"
                                       style="color:green; font-weight:bold;">SHOW</a>
                                <?php } else { ?>
                                    <a href="toggle_status_graduation_scheme.php?id=<?php echo $row['scheme_id']; ?>&status=1"
                                       style="color:red; font-weight:bold;">HIDE</a>
                                <?php } ?>
                            </td>

                            <td>
                                <a href="delete_graduation_schemeofstudy.php?id=<?php echo $row['scheme_id']; ?>"
                                   onclick="return confirm('Are you sure you want to delete this record?')">
                                    <span class="fa fa-trash-o"></span>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php
                } else {
                    echo "<h3>No Graduation Scheme Found</h3>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
