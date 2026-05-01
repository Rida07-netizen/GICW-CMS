<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">Publications</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add_publication.php">Add Data</a>
            </div>
            <div class="col-md-12">
            <?php
                include "config.php";

                $limit  = 5;
                $page   = isset($_GET['page']) ? (int) $_GET['page'] : 1;
                $offset = ($page - 1) * $limit;

                $sql = "SELECT fp.id, fp.faculty_id, fp.title, fp.status,
                               d.department_name
                        FROM facultypublication AS fp
                        LEFT JOIN department AS d ON fp.department_id = d.department_id
                        ORDER BY fp.id DESC
                        LIMIT {$offset}, {$limit}";

                $result   = mysqli_query($conn, $sql) or die("Query Failed: " . mysqli_error($conn));
                $num_rows = mysqli_num_rows($result);

                if ($num_rows > 0) {
            ?>
                <table class="content-table">
                    <thead>
                        <th>#</th>
                        <th>Faculty ID</th>
                        <th>Title</th>
                        <th>Department</th>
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
                            <td><?php echo $row['faculty_id']; ?></td>
                            <td><?php echo $row['title']; ?></td>
                            <td><?php echo !empty($row['department_name']) ? $row['department_name'] : 'N/A'; ?></td>
                            <td>
                                <a href='toggle-publication.php?id=<?php echo $row['id']; ?>&status=<?php echo $status; ?>&page=<?php echo $page; ?>'
                                   class='status-toggle <?php echo ($status == 1) ? "status-show" : "status-hide"; ?>'>
                                    <?php echo ($status == 1) ? "SHOW" : "HIDE"; ?>
                                </a>
                            </td>
                            <td>
                                <a href="delete_publication.php?id=<?php echo $row['id']; ?>">
                                    <span class='fa fa-trash-o'></span>
                                </a>
                            </td>
                            <td>
                                <a href="update_publication.php?id=<?php echo $row['id']; ?>">
                                    <span class='fa fa-edit'></span>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>

            <?php } else { ?>
                <h3>No Result Found.</h3>
            <?php } ?>

            <!-- Pagination -->
            <?php
                $sql1          = "SELECT COUNT(*) AS total FROM facultypublication";
                $result1       = mysqli_query($conn, $sql1) or die("Query Failed: " . mysqli_error($conn));
                $row1          = mysqli_fetch_assoc($result1);
                $total_records = $row1['total'];
                $total_page    = ceil($total_records / $limit);

                if ($total_page > 1) {
                    echo "<ul class='pagination admin-pagination'>";

                    if ($page > 1) {
                        echo '<li><a href="get_publication.php?page=' . ($page - 1) . '">Prev</a></li>';
                    }

                    for ($i = 1; $i <= $total_page; $i++) {
                        $active = ($i == $page) ? "active" : "";
                        echo '<li class="' . $active . '"><a href="get_publication.php?page=' . $i . '">' . $i . '</a></li>';
                    }

                    if ($page < $total_page) {
                        echo '<li><a href="get_publication.php?page=' . ($page + 1) . '">Next</a></li>';
                    }

                    echo "</ul>";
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