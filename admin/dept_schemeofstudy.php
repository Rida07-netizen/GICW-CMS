<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">Department scheme of study</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add_dept_schemeofstudy.php">Add Data</a>
            </div>
            <div class="col-md-12">
            <?php
                include "config.php";
                $limit = 5;

                if (isset($_GET['page'])) {
                    $page = (int) $_GET['page'];
                } else {
                    $page = 1;
                }

                $offset = ($page - 1) * $limit;

                $sql    = "SELECT * FROM department
                           INNER JOIN dept_schemeofstudy
                           ON department.department_id = dept_schemeofstudy.department_id
                           LIMIT {$offset},{$limit}";
                $result = mysqli_query($conn, $sql) or die("Query Failed.");

                if (mysqli_num_rows($result) > 0) {
            ?>
                <table class="content-table">
                    <thead>
                        <th>Sr.</th>
                        <th>Department Name</th>
                        <th>Road Map</th>
                        <th>Outline</th>
                        <th>Status</th>
                        <th>Delete</th>
                        <th>Update</th>
                    </thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) {
                        $status = isset($row['status']) ? (int) $row['status'] : 1;
                    ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['department_name']; ?></td>
                            <td><img src="upload/<?php echo $row['Road_Map']; ?>"></td>
                            <td><img src="upload/<?php echo $row['Outline']; ?>"></td>
                            <td>
                                <a href='toggle-dept_schemeofstudy.php?id=<?php echo $row['id']; ?>&status=<?php echo $status; ?>&page=<?php echo $page; ?>'
                                   class='status-toggle <?php echo ($status == 1) ? "status-show" : "status-hide"; ?>'>
                                    <?php echo ($status == 1) ? "SHOW" : "HIDE"; ?>
                                </a>
                            </td>
                            <td><a href="delete_dept_schemeofstudy.php?id=<?php echo $row['id']; ?>"><span class='fa fa-trash-o'></span></a></td>
                            <td><a href="update_dept_schemeofstudy.php?id=<?php echo $row['id']; ?>"><span class='fa fa-edit'></span></a></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>

            <?php } else { ?>
                <h3>NO Result Found.</h3>
            <?php } ?>

            <!-- Pagination -->
            <?php
                $sql1    = "SELECT * FROM dept_schemeofstudy";
                $result1 = mysqli_query($conn, $sql1) or die("Query Failed.");

                if (mysqli_num_rows($result1) > 0) {
                    $total_records = mysqli_num_rows($result1);
                    $total_page    = ceil($total_records / $limit);

                    echo "<ul class='pagination admin-pagination'>";

                    if ($page > 1) {
                        echo '<li><a href="dept_schemeofstudy.php?page=' . ($page - 1) . '">Prev</a></li>';
                    }

                    for ($i = 1; $i <= $total_page; $i++) {
                        $active = ($i == $page) ? "active" : "";
                        echo '<li class="' . $active . '"><a href="dept_schemeofstudy.php?page=' . $i . '">' . $i . '</a></li>';
                    }

                    if ($total_page > $page) {
                        echo '<li><a href="dept_schemeofstudy.php?page=' . ($page + 1) . '">Next</a></li>';
                    }

                    echo '</ul>';
                }
            ?>

            </div>
        </div>
    </div>
</div>

<style>
.status-toggle {
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    letter-spacing: 0.5px;
}
.status-toggle:hover { text-decoration: none; opacity: 0.75; }
.status-show { color: #28a745; }
.status-hide { color: #dc3545; }
</style>

<?php include "footer.php"; ?>