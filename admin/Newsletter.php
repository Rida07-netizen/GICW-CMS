<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Newsletter</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">
                <?php
                include "config.php";

                $sql = "SELECT * FROM newsletter";
                $result = mysqli_query($conn, $sql) or die("Query Failed.");
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>

                <!-- Newsletter Update Form -->
                <form action="save-newsletter.php" method="POST" enctype="multipart/form-data">

                    <!-- Cover Image -->
                    <div class="form-group">
                        <label>Cover Photo</label>
                        <input type="file" name="logo1" class="form-control">

                        <?php
                        // Show cover image if exists, else Coming Soon
                        $coverImg = !empty($row['cover_image']) && file_exists("images/" . $row['cover_image'])
                            ? $row['cover_image']
                            : "coming-soon.png";
                        ?>
                        <img src="images/<?php echo $coverImg; ?>?v=<?php echo time(); ?>" width="150">

                        <input type="hidden" name="old_logo1" value="<?php echo $row['cover_image']; ?>">
                    </div>

                    <!-- Newsletter File -->
                    <div class="form-group">
                        <label>Attach Newsletter</label>
                        <input type="file" name="logo2" class="form-control">

                        <?php
                        $newsFile = !empty($row['Newsletter_file']) && file_exists("images/" . $row['Newsletter_file'])
                            ? $row['Newsletter_file']
                            : "coming-soon.png";
                        ?>
                        <img src="images/<?php echo $newsFile; ?>?v=<?php echo time(); ?>" width="150">

                        <input type="hidden" name="old_logo2" value="<?php echo $row['Newsletter_file']; ?>">
                    </div>

                    <input type="submit" name="submit" class="btn btn-primary" value="Update">
                </form>

                <?php
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
