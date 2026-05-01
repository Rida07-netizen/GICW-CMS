<?php include "header.php"; 
  if( $_SESSION["user_role"] == '0'){
    header ("Location:{$hostname}/admin/post.php");
  }
if(isset($_POST['sumbit'])){
    include "config.php";

    $mlcat_id=mysqli_real_escape_string($conn,$_POST['cat_id']);
    $mlcat_name=mysqli_real_escape_string($conn,$_POST['cat_name']);
   
 $sql = "UPDATE maritlist_category SET MaritList_Category_name = '{$mlcat_name}' WHERE MaritLis_category_id = '{$mlcat_id}'";
   if(mysqli_query($conn,$sql)){
         header ("Location:{$hostname}/admin/maritlist_category.php");
     }       
}
?>
  <div id="admin-content">
      <div class="container">
          <div class="row">
              <div class="col-md-12">
                  <h1 class="adin-heading"> Update Category</h1>
              </div>
              <div class="col-md-offset-3 col-md-6">
              <?php
                include "config.php";
                $mlcat_id = $_GET['id'];
                $sql= "SELECT * FROM maritlist_category WHERE MaritLis_category_id = {$mlcat_id}";
                $result =mysqli_query($conn,$sql) or die("Query Failed.");
                if(mysqli_num_rows($result) >0){
                    while($row = mysqli_fetch_assoc($result)){
                
              ?>
                  <form action="<?php $_SERVER['PHP_SELF']; ?>" method ="POST">
                      <div class="form-group">
                          <input type="hidden" name="cat_id"  class="form-control" value="<?php echo $row['MaritLis_category_id']; ?>" placeholder="">
                      </div>
                      <div class="form-group">
                          <label>Category Name</label>
                          <input type="text" name="cat_name" class="form-control" value="<?php echo $row['MaritList_Category_name']; ?>"  placeholder="" required>
                      </div>
                      <input type="submit" name="sumbit" class="btn btn-primary" value="Update" required />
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
