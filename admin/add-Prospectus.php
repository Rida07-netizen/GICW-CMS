<?php include "header.php";
 ?>
  <div id="admin-content">
      <div class="container">
         <div class="row">
             <div class="col-md-12">
                 <h1 class="admin-heading">Add Prospectus</h1>
             </div>
              <div class="col-md-offset-3 col-md-6">
                  <!-- Form -->
                  <form  action="save-prospectus.php" method="POST" enctype="multipart/form-data">
                      <div class="form-group">
                          <label for="post_title">Year</label>
                          <input type="text" name="post_title" class="form-control" autocomplete="off" required>
                      </div>
                      <div class="form-group">
                          <label for="exampleInputPassword1">Attach Prospectus</label>
                          <input type="file" name="fileToUpload" required>
                      </div>
                      <div class="form-group">
                          <label for="exampleInputPassword1">Attach Cover Photo</label>
                          <input type="file" name="cover_fileToUpload" required >
                      </div>
                      <input type="submit" name="submit" class="btn btn-primary" value="Save" required />
                  </form>
                  <!--/Form -->
              </div>
          </div>
      </div>
  </div>
<?php include "footer.php"; ?>
