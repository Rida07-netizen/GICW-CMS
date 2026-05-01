<?php
include('header.php'); 
include('connect.php'); // Make sure $conn is defined

// Get ID from URL and validate
if(!isset($_GET['id']) || empty($_GET['id'])){
    die("Invalid ID");
}

$id = intval($_GET['id']);

// Fetch data for this ID
$sql = "SELECT * FROM about_department WHERE id = $id";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);
?>

<div id="admin-content">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1 class="admin-heading">Update About Department</h1>
      </div>
      <div class="col-md-offset-3 col-md-6">

        <form action="save_update_about.php" method="post" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="hidden" name="oldimage" value="<?php echo $row['image']; ?>">

            <div class="form-group">
                <label>Vision</label>
                <textarea name="vision" class="form-control" cols="50"><?php echo $row['vision']; ?></textarea>
            </div>

            <div class="form-group">
                <label>Mission</label>
                <textarea name="mission" class="form-control" cols="50"><?php echo $row['mission']; ?></textarea>
            </div>

            <div class="form-group">
                <label>Introduction</label>
                <textarea name="introduction" class="form-control" cols="50"><?php echo $row['introduction']; ?></textarea>
            </div>

            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image">
                <br>
                <?php if(!empty($row['image']) && file_exists("upload/".$row['image'])): ?>
                    <img src="upload/<?php echo $row['image']; ?>" height="150px">
                <?php endif; ?>
            </div>

            <div class="form-group" style="text-align:center;">
                <input type="submit" class="btn btn-primary" name="update" value="Update About">
            </div>

        </form>

      </div>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
