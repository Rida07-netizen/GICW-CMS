<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">Department Information</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="insert_data.php">Add Data</a>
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
                           INNER JOIN about_department ON department.department_id = about_department.department_id
                           ORDER BY department.department_id LIMIT {$offset},{$limit}";
                $result = mysqli_query($conn, $sql) or die("Query Failed.");

                if (mysqli_num_rows($result) > 0) {
            ?>
                <table class="content-table">
                    <thead>
                        <th>Department ID</th>
                        <th>Department Name</th>
                        <th>Vision</th>
                        <th>Mission</th>
                        <th>Introduction</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Delete</th>
                        <th>Update</th>
                    </thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) {
                        $status = isset($row['status']) ? (int) $row['status'] : 1;
                    ?>
                        <tr>
                            <td><?php echo $row['department_id']; ?></td>
                            <td><?php echo $row['department_name']; ?></td>
                            <td><?php echo $row['vision']; ?></td>
                            <td><?php echo $row['mission']; ?></td>
                            <td><?php echo $row['introduction']; ?></td>
                            <td>
                                <img style="width: 100px; height: 100px;" src="upload/<?php echo $row['image']; ?>">
                            </td>
                            <td>
                                <a href='toggle-department.php?id=<?php echo $row['id']; ?>&status=<?php echo $status; ?>&page=<?php echo $page; ?>'
                                   class='status-toggle <?php echo ($status == 1) ? "status-show" : "status-hide"; ?>'>
                                    <?php echo ($status == 1) ? "SHOW" : "HIDE"; ?>
                                </a>
                            </td>
                            <td>
                                <a href="delete_about.php?id=<?php echo $row['id']; ?>"><span class='fa fa-trash-o'></span></a>
                            </td>
                            <td>
                                <a href="update_about.php?id=<?php echo $row['id']; ?>"><span class='fa fa-edit'></span></a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>

            <?php } else { ?>
                <h3>NO Result Found.</h3>
            <?php } ?>

            <!-- Pagination -->
            <?php
                $sql1    = "SELECT * FROM department";
                $result1 = mysqli_query($conn, $sql1) or die("Query Failed.");

                if (mysqli_num_rows($result1) > 0) {
                    $total_records = mysqli_num_rows($result1);
                    $total_page    = ceil($total_records / $limit);

                    echo "<ul class='pagination admin-pagination'>";

                    if ($page > 1) {
                        echo '<li><a href="about_insert_data.php?page=' . ($page - 1) . '">Prev</a></li>';
                    }

                    for ($i = 1; $i <= $total_page; $i++) {
                        $active = ($i == $page) ? "active" : "";
                        echo '<li class="' . $active . '"><a href="about_insert_data.php?page=' . $i . '">' . $i . '</a></li>';
                    }

                    if ($total_page > $page) {
                        echo '<li><a href="about_insert_data.php?page=' . ($page + 1) . '">Next</a></li>';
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