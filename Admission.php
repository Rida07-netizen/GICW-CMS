<?php
include 'main_header.php';
echo '<link rel="stylesheet" type="text/css" href="main_css/ammara_style.css">';
include "config.php";

// Fetch admission policy
$sql = "SELECT * FROM `admission-policy` LIMIT 1";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    $policy = mysqli_fetch_assoc($result);
} else {
    $policy = null; // No policy in DB
}
?>

<!------------------------------------content---------------------------------->
<br>
<div class="container-fluid">
  <div class="row">
    <!-- Left Sidebar -->
    <div class="col-sm-3">
      <div class="abtlink" id="abtlink">
        <h2 class="about-heading">Admissions</h2>
        <div class="list-group">
          <a href="AdmissioNotice.php" style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action active list">ADMISSION NOTICE</a>
          <a href="Regulations.php" class="list-group-item list-group-item-action list">REGULATIONS</a>
          <a href="MeritListMain.php" class="list-group-item list-group-item-action list">MERIT LIST</a>
          <a href="Intermediate.php" class="list-group-item list-group-item-action list">INTERMEDIATE</a>
          <a href="Graduate.php" class="list-group-item list-group-item-action list">GRADUATE</a>
          <a href="Prospectus.php" class="list-group-item list-group-item-action list">PROSPECTUS</a>
          <a href="FeeStructure.php" class="list-group-item list-group-item-action list">FEE STRUCTURE</a>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-sm-9 cardtitle">
      <div class="abtdetail" id="abtdetail">
        <h2 class="about-heading">ADMISSION NOTICES</h2>

        <!-- Intermediate Admission Policy Card -->
        <div class="container" style="width:100%;">
          <div class="card mb-3">
            <div class="card-header about-heading-simple title_bar text-white" style="background-color: rgb(2, 17, 59);">
              <b><i>ADMISSION IN INTERMEDIATE</i></b>
            </div>
            <div class="card-body">
              <?php if($policy): ?>
                <h6 class="card-title cardsize">
                  <a href="intermediate.php">Admission Policy <?php echo $policy['INTERMEDIATE_Year']; ?></a>
                </h6>
                <p><?php echo nl2br($policy['INTERMEDIATE_desc']); ?></p>
              <?php else: ?>
                <p>No admission policy available at the moment.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- Graduation Admission Policy Card -->
        <div class="container" style="width:100%;">
          <div class="card mb-3">
            <div class="card-header about-heading-simple title_bar text-white" style="background-color: rgb(2, 17, 59);">
              <b><i>ADMISSION IN GRADUATION</i></b>
            </div>
            <div class="card-body">
              <?php if($policy): ?>
                <h6 class="card-title cardsize">
                  <a href="graduate.php">Admission Policy <?php echo $policy['GRADUATION_year']; ?></a>
                </h6>
                <p><?php echo nl2br($policy['GRADUATION_desc']); ?></p>
              <?php else: ?>
                <p>No admission policy available at the moment.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- JS Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>

<!---------------------------------- Footer---------------------------------->
<?php include 'main_footer.php'; ?>
