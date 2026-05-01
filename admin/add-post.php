<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">

            <div class="col-md-12">
                <h1 class="admin-heading">Add New Post / Event</h1>
            </div>

            <div class="col-md-offset-3 col-md-6">
                <!-- Form -->
                <form action="save-post.php" method="POST" enctype="multipart/form-data">

                    <!-- TITLE -->
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="post_title" class="form-control" autocomplete="off" required>
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="postdesc" class="form-control" rows="5" required></textarea>
                    </div>

                    <!-- CATEGORY -->
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control" required>
                            <option disabled selected>Select Category</option>
                            <?php
                            include "config.php";
                            $sql = "SELECT * FROM category";
                            $result = mysqli_query($conn,$sql);
                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_assoc($result)){
                                    echo "<option value='{$row['category_id']}'>{$row['category_name']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <!-- FEATURED IMAGE (MAIN IMAGE) -->
                    <div class="form-group">
                        <label>Featured Image (Main)</label>
                        <input type="file" name="fileToUpload" class="form-control" required>
                    </div>

                    <!-- MULTIPLE EVENT IMAGES -->
                    <div class="form-group">
                        <label>Event Images (Multiple)</label>
                        <input type="file" name="event_images[]" class="form-control" multiple accept="image/*">
                        <small style="color:gray">
                            You can select multiple images for event slider
                        </small>
                    </div>

                    <!-- SUBMIT -->
                    <input type="submit" name="submit" class="btn btn-primary" value="Save Post">

                </form>
                <!--/Form -->
            </div>

        </div>
    </div>
</div>
<?php include "footer.php"; ?>
