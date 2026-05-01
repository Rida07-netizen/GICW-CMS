<?php 
include('header.php'); 
include('connect.php'); 

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
} else {
    die("Invalid Faculty ID.");
}

// 1. Fetch Main Profile
$stmt = $conn->prepare("SELECT * FROM facultyprofiles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Faculty not found.");
}
$row = $result->fetch_assoc();

// 2. Fetch Existing Publications
$pubs = mysqli_query($conn, "SELECT * FROM facultypublication WHERE faculty_id = $id");

// 3. Fetch Existing Seminars/Workshops
$sems = mysqli_query($conn, "SELECT * FROM facultycourses WHERE faculty_id = $id");
?>

<style>
    .dynamic-section { background: #f9f9f9; padding: 15px; border: 1px solid #ddd; margin-bottom: 20px; border-radius: 5px; }
    .admin-heading { margin-bottom: 30px; color: #337ab7; font-weight: bold; }
</style>

<div id="admin-content">
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
          <h1 class="admin-heading">Update Faculty Data</h1>
      </div>
      <div class="col-md-offset-2 col-md-8">
          <form action="save_update_facultymember.php" method="POST" enctype="multipart/form-data" autocomplete="off">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <input type="hidden" name="oldimage" value="<?php echo $row['image']; ?>">
              <input type="hidden" name="dept_id" value="<?php echo $row['department_id']; ?>">

              <div class="row">
                  <div class="col-md-6">
                      <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($row['name']); ?>" required></div>
                  </div>
                  <div class="col-md-6">
                      <div class="form-group"><label>Email</label><input type="email" name="email_id" class="form-control" value="<?php echo htmlspecialchars($row['email_id']); ?>" required></div>
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-6">
                      <div class="form-group"><label>Last Education</label><input type="text" name="last_education" class="form-control" value="<?php echo htmlspecialchars($row['last_education']); ?>" required></div>
                  </div>
                  <div class="col-md-6">
                      <div class="form-group"><label>Designation</label><input type="text" name="designation" class="form-control" value="<?php echo htmlspecialchars($row['designation']); ?>" required></div>
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-6">
                      <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($row['phone']); ?>"></div>
                  </div>
                  <div class="col-md-6">
                      <div class="form-group"><label>Fax</label><input type="text" name="fax" class="form-control" value="<?php echo htmlspecialchars($row['fax']); ?>"></div>
                  </div>
              </div>

              <div class="form-group"><label>Address</label><input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($row['address']); ?>"></div>

              <div class="form-group">
                  <label>Biography</label>
                  <textarea name="biography" class="form-control" rows="4"><?php echo htmlspecialchars($row['biography']); ?></textarea>
              </div>

              <div class="dynamic-section">
                  <h4>Edit Projects / Publications</h4>
                  <div id="pub_area">
                      <?php while($p = mysqli_fetch_assoc($pubs)) { ?>
                          <div class="input-group" style="margin-bottom:10px;">
                              <input type="text" name="pub_titles[]" class="form-control" value="<?php echo htmlspecialchars($p['title']); ?>">
                              <span class="input-group-addon" style="background: #eee; color: #999;">Existing</span>
                          </div>
                      <?php } ?>
                      <input type="text" name="pub_titles[]" class="form-control" placeholder="Add New Publication Title">
                  </div>
                  <button type="button" class="btn btn-xs btn-info" onclick="addPub()" style="margin-top:5px;">+ Add Another Row</button>
              </div>

              <div class="dynamic-section">
                  <h4>Edit Seminars / Workshops</h4>
                  <div id="sem_area">
                      <?php while($s = mysqli_fetch_assoc($sems)) { ?>
                          <div class="row" style="margin-bottom:10px;">
                              <div class="col-md-3">
                                  <select name="sem_types[]" class="form-control">
                                      <option <?php if($s['type']=='Seminar') echo 'selected'; ?>>Seminar</option>
                                      <option <?php if($s['type']=='Workshop') echo 'selected'; ?>>Workshop</option>
                                  </select>
                              </div>
                              <div class="col-md-5">
                                  <input type="text" name="sem_titles[]" class="form-control" value="<?php echo htmlspecialchars($s['title']); ?>">
                              </div>
                              <div class="col-md-4">
                                  <input type="text" name="sem_univs[]" class="form-control" value="<?php echo htmlspecialchars($s['university']); ?>">
                              </div>
                          </div>
                      <?php } ?>
                      <div class="row">
                          <div class="col-md-3"><select name="sem_types[]" class="form-control"><option>Seminar</option><option>Workshop</option></select></div>
                          <div class="col-md-5"><input type="text" name="sem_titles[]" class="form-control" placeholder="New Title"></div>
                          <div class="col-md-4"><input type="text" name="sem_univs[]" class="form-control" placeholder="New University"></div>
                      </div>
                  </div>
                  <button type="button" class="btn btn-xs btn-info" onclick="addSem()" style="margin-top:5px;">+ Add Another Row</button>
              </div>

              <div class="form-group">
                  <label>Update Image</label>
                  <input type="file" name="new-image">
                  <br>
                  <img src="upload/faculty/<?php echo $row['image']; ?>" height="100px" style="border: 1px solid #ccc; border-radius: 4px;">
              </div>

              <input type="submit" name="submit" class="btn btn-primary btn-lg btn-block" value="Save Changes">
          </form>
      </div>
    </div>
  </div>
</div>

<script>
function addPub() {
    var div = document.createElement('div');
    div.style.marginTop = "5px";
    div.innerHTML = '<input type="text" name="pub_titles[]" class="form-control" placeholder="Enter Publication Title">';
    document.getElementById('pub_area').appendChild(div);
}

function addSem() {
    var div = document.createElement('div');
    div.className = 'row';
    div.style.marginTop = '10px';
    div.innerHTML = '<div class="col-md-3"><select name="sem_types[]" class="form-control"><option>Seminar</option><option>Workshop</option></select></div>' +
                    '<div class="col-md-5"><input type="text" name="sem_titles[]" class="form-control" placeholder="Title"></div>' +
                    '<div class="col-md-4"><input type="text" name="sem_univs[]" class="form-control" placeholder="University"></div>';
    document.getElementById('sem_area').appendChild(div);
}
</script>

<?php include('footer.php'); ?>