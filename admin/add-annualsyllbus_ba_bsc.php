<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Add Annual Syllabus B.A/B.Sc</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">
                <!-- Form -->
                <form action="save-annualsyllbus_ba_bsc.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="form-group">
                        <label for="post_title">Title</label>
                        <input type="text" name="post_title" class="form-control" autocomplete="off" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="fileToUpload">Attach Annual Syllabus</label>
                        <input type="file" name="fileToUpload" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status (Show/Hide)</label>
                        <select name="status" class="form-control" required>
                            <option value="show">Show</option>
                            <option value="hide" selected>Hide</option>
                        </select>
                    </div>
                    
                    <input type="submit" name="submit" class="btn btn-primary" value="Save" />
                </form>
                <!--/Form -->
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
