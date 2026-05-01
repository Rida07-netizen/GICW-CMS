<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">Gallery</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-gallery.php">add picture</a>
            </div>

            <div class="col-md-12">
                <table class="content-table">
                <?php
                include "config.php";

                $limit = 5;
                $page = isset($_GET['page']) ? $_GET['page'] : 1;
                $offset = ($page - 1) * $limit;

                $sql = "SELECT * FROM gallery ORDER BY id DESC LIMIT {$offset},{$limit}";
                $result = mysqli_query($conn, $sql) or die("Query Failed.");

                if(mysqli_num_rows($result) > 0){
                ?>
                    <thead>
                        <th>S.No.</th>
                        <th>Title</th>
                        <th>Cover Photo</th>
                        <th>Date</th>
                        <th>Edit</th>
                        <th>Delete</th>
                        <th>Status</th>
                    </thead>

                    <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['bio']; ?></td>
                            <td><?php echo $row['Cover_photo']; ?></td>
                            <td><?php echo $row['gallery_date']; ?></td>

                            <td class='edit'>
                                <a href='update-gallery.php?id=<?php echo $row['id']; ?>'>
                                    <i class='fa fa-edit'></i>
                                </a>
                            </td>

                            <td class='delete'>
                                <a href='delete-gallery.php?id=<?php echo $row['id']; ?>'>
                                    <i class='fa fa-trash-o'></i>
                                </a>
                            </td>

                            <td>
                            <?php if($row['status'] == 1){ ?>
                                <a href="change_gallery_status.php?id=<?php echo $row['id']; ?>&status=0"
                                   style="color:green; font-weight:bold;">
                                   SHOW
                                </a>
                            <?php } else { ?>
                                <a href="change_gallery_status.php?id=<?php echo $row['id']; ?>&status=1"
                                   style="color:red; font-weight:bold;">
                                   HIDE
                                </a>
                            <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>

                <?php
                } else {
                    echo "<h3>No Result Found</h3>";
                }

                // Pagination
                $sql1 = "SELECT * FROM gallery";
                $result1 = mysqli_query($conn, $sql1);
                $total_records = mysqli_num_rows($result1);
                $total_page = ceil($total_records / $limit);

                echo "<ul class='pagination admin-pagination'>";
                if($page > 1){
                    echo '<li><a href="gallery.php?page='.($page - 1).'">Prev</a></li>';
                }

                for($i = 1; $i <= $total_page; $i++){
                    $active = ($i == $page) ? "active" : "";
                    echo '<li class="'.$active.'"><a href="gallery.php?page='.$i.'">'.$i.'</a></li>';
                }

                if($page < $total_page){
                    echo '<li><a href="gallery.php?page='.($page + 1).'">Next</a></li>';
                }
                echo "</ul>";
                ?>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
