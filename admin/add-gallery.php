<?php include "header.php";
 ?>
  <div id="admin-content">
      <div class="container">
         <div class="row">
             <div class="col-md-12">
                 <h1 class="admin-heading">Add New Picture</h1>
             </div>
              <div class="col-md-offset-3 col-md-6">
                  <!-- Form -->
                  <form  action="save-gallery.php" method="POST" enctype="multipart/form-data">
                      <div class="form-group">
                          <label for="post_title">Title</label>
                          <input type="text" name="post_title" class="form-control" autocomplete="off" required>
                      </div>
                      <div class="form-group">
                          <label for="exampleInputPassword1">Cover Photo</label>
                          <input type="file" name="cover_fileToUpload" required>
                      </div>
                      <div class="form-group">
                          <label for="exampleInputPassword1">Attach Photo 1</label>
                          <input type="file" name="fileToUpload1" >
                      </div>
                      <div class="form-group">
                          <label for="exampleInputPassword1">Attach Photo 2</label>
                          <input type="file" name="fileToUpload2" >
                      </div>
                      <div class="form-group">
                          <label for="exampleInputPassword1">Attach Photo 3</label>
                          <input type="file" name="fileToUpload3" >
                      </div>
                      <div class="form-group">
                          <label for="exampleInputPassword1">Attach Photo 4</label>
                          <input type="file" name="fileToUpload4" >
                      </div>
                      <div class="form-group">
                          <label for="exampleInputPassword1">Attach Photo 5</label>
                          <input type="file" name="fileToUpload5" >
                      </div>
                      <div class="form-group">
                          <label for="exampleInputPassword1">Attach Photo 6</label>
                          <input type="file" name="fileToUpload6" >
                      </div>
                      <div class="form-group">
                          <label for="exampleInputPassword1">Attach Photo 7</label>
                          <input type="file" name="fileToUpload7" >
                      </div>
                      <input type="submit" name="submit" class="btn btn-primary" value="Save" required />
                  </form>
                  <!--/Form -->
              </div>
          </div>
      </div>
  </div>
<?php include "footer.php"; ?>
