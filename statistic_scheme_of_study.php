<?php include('main_header.php'); ?>

<link rel="stylesheet" href="main_css/sumara-css.css" />
<br>

<div class="container-fluid">
  <div class="row content-margin">

    <!-- LEFT SIDEBAR -->
    <div class="col-sm-3">
      <div class="abtlink">
        <h6 class="about-heading">Faculty of Sciences</h6>
        <div class="list-group">
          <a href="dept_statistic.php" class="list-group-item list-group-item-action list">Introduction</a>
          <a href="statistic_vision_mission.php" class="list-group-item list-group-item-action list">Vision & Mission</a>
          <a href="statistic_scheme_of_study.php"
             class="list-group-item list-group-item-action active list"
             style="background-color: rgb(2, 17, 59);">Scheme of studies</a>
          <a href="Admission.php" class="list-group-item list-group-item-action list">Admission</a>
          <a href="statistic_faculty_profile.php" class="list-group-item list-group-item-action list">Faculty Profiles</a>
        </div>
      </div>
    </div>

    <!-- RIGHT CONTENT -->
    <div class="col-sm-9">
      <div class="abtdetail">
        <h2 class="about-heading">SCHEME OF STUDIES</h2>

        <div id="accordion" class="myaccordion">

          <!-- ================= INTERMEDIATE ================= -->
          <div class="card">
            <div class="card-header" id="headingIntermediate">
              <h2 class="mb-0">
                <button class="d-flex align-items-center justify-content-between btn btn-link collapsed"
                        data-toggle="collapse" data-target="#collapseIntermediate"
                        aria-expanded="false" aria-controls="collapseIntermediate">
                  FOR INTERMEDIATE
                  <span class="fa-stack fa-sm">
                    <i class="fas fa-circle fa-stack-2x"></i>
                    <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                  </span>
                </button>
              </h2>
            </div>

            <div id="collapseIntermediate" class="collapse" aria-labelledby="headingIntermediate" data-parent="#accordion">
              <div class="card-body">
                <?php
                include "database/connect.php";

                $sql = "SELECT roadmap, outline 
                        FROM schemeofstudy_intermediate 
                        WHERE department_id = 13 AND status = 1"; // replace 13 with your Statistics department ID
                $result = $con->query($sql);

                if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                    if (!empty($row['roadmap']) || !empty($row['outline'])) {
                ?>
                      <ul class="list_margin">
                        <?php if (!empty($row['roadmap'])) { ?>
                          <li>
                            <a href="database/pdf/<?php echo urlencode($row['roadmap']); ?>" target="_blank">Road Map</a>
                          </li>
                        <?php } ?>
                        <?php if (!empty($row['outline'])) { ?>
                          <li>
                            <a href="database/pdf/<?php echo urlencode($row['outline']); ?>" target="_blank">Outline</a>
                          </li>
                        <?php } ?>
                      </ul>
                <?php
                    }
                  }
                } else {
                  echo "<p>No records available.</p>";
                }
                ?>
              </div>
            </div>
          </div>

          <!-- ================= GRADUATION ================= -->
          <div class="card">
            <div class="card-header" id="headingGraduation">
              <h2 class="mb-0">
                <button class="d-flex align-items-center justify-content-between btn btn-link collapsed"
                        data-toggle="collapse" data-target="#collapseGraduation"
                        aria-expanded="false" aria-controls="collapseGraduation">
                  FOR GRADUATION
                  <span class="fa-stack fa-sm">
                    <i class="fas fa-circle fa-stack-2x"></i>
                    <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                  </span>
                </button>
              </h2>
            </div>

            <div id="collapseGraduation" class="collapse" aria-labelledby="headingGraduation" data-parent="#accordion">
              <div class="card-body">
                <?php
                $sql = "SELECT roadmap, outline 
                        FROM schemeofstudy_graduation 
                        WHERE department_id = 8 AND status = 1"; // replace 13 with your Statistics department ID
                $result = $con->query($sql);

                if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                    if (!empty($row['roadmap']) || !empty($row['outline'])) {
                ?>
                      <ul class="list_margin">
                        <?php if (!empty($row['roadmap'])) { ?>
                          <li>
                            <a href="admin/pdf/<?php echo urlencode($row['roadmap']); ?>" target="_blank">Road Map</a>
                          </li>
                        <?php } ?>
                        <?php if (!empty($row['outline'])) { ?>
                          
                        <?php } ?>
                      </ul>
                <?php
                    }
                  }
                } else {
                  echo "<p>No records available.</p>";
                }
                ?>
              </div>
            </div>
          </div>

        </div> <!-- end accordion -->
      </div>
    </div>

  </div>
</div>

<?php include('main_footer.php'); ?>
