<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">All Categories</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-category.php">add category</a>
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

                $sql    = "SELECT * FROM category ORDER BY category_id DESC LIMIT {$offset},{$limit}";
                $result = mysqli_query($conn, $sql) or die("Query Failed.");

                if (mysqli_num_rows($result) > 0) {
            ?>
                <table class="content-table">
                    <thead>
                        <th>S.No.</th>
                        <th>Category Name</th>
                        <th>Post</th>
                        <th>Status</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) {
                        $status = isset($row['status']) ? (int) $row['status'] : 1;
                    ?>
                        <tr>
                            <td class='id'><?php echo $row['category_id']; ?></td>
                            <td><?php echo $row['category_name']; ?></td>
                            <td><?php echo $row['post']; ?></td>

                            <!-- Status toggle -->
                            <td>
                                <a href='toggle-category.php?id=<?php echo $row["category_id"]; ?>&status=<?php echo $status; ?>&page=<?php echo $page; ?>'
                                   class='status-toggle <?php echo ($status == 1) ? "status-show" : "status-hide"; ?>'>
                                    <?php echo ($status == 1) ? "SHOW" : "HIDE"; ?>
                                </a>
                            </td>

                            <td class='edit'>
                                <a href='update-category.php?id=<?php echo $row["category_id"]; ?>'>
                                    <i class='fa fa-edit'></i>
                                </a>
                            </td>
                            <td class='delete'>
                                <a href='delete-category.php?id=<?php echo $row["category_id"]; ?>'>
                                    <i class='fa fa-trash-o'></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>

            <?php } ?>

            <!-- Pagination -->
            <?php
                $sql1    = "SELECT * FROM category";
                $result1 = mysqli_query($conn, $sql1) or die("Query Failed.");

                if (mysqli_num_rows($result1) > 0) {
                    $total_records = mysqli_num_rows($result1);
                    $total_page    = ceil($total_records / $limit);

                    echo "<ul class='pagination admin-pagination'>";

                    if ($page > 1) {
                        echo '<li><a href="category.php?page=' . ($page - 1) . '">Prev</a></li>';
                    }

                    for ($i = 1; $i <= $total_page; $i++) {
                        $active = ($i == $page) ? "active" : "";
                        echo '<li class="' . $active . '"><a href="category.php?page=' . $i . '">' . $i . '</a></li>';
                    }

                    if ($total_page > $page) {
                        echo '<li><a href="category.php?page=' . ($page + 1) . '">Next</a></li>';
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
.status-toggle:hover {
    text-decoration: none;
    opacity: 0.75;
}
/* SHOW = green (currently visible, click will hide it) */
.status-show {
    color: #28a745;
}
/* HIDE = red (currently hidden, click will show it) */
.status-hide {
    color: #dc3545;
}
</style>

<?php include "footer.php"; ?>