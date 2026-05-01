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
          <a href="dept_botny.php" class="list-group-item list-group-item-action list">Introduction</a>
          <a href="botny_scheme_of_study.php"
             class="list-group-item list-group-item-action active list"
             style="background-color: rgb(2, 17, 59);">Scheme of studies</a>
          <a href="Admission.php" class="list-group-item list-group-item-action list">Admission</a>
          <a href="botny_fucalty_profile.php" class="list-group-item list-group-item-action list">Faculty Profiles</a>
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
            <div class="card-header" id="headingFour">
              <h2 class="mb-0">
                <button class="btn btn-link collapsed d-flex justify-content-between align-items-center"
                        data-toggle="collapse" data-target="#collapseFour">
                  FOR INTERMEDIATE
                  <span class="fa-stack fa-sm">
                    <i class="fas fa-circle fa-stack-2x"></i>
                    <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                  </span>
                </button>
              </h2>
            </div>

            <div id="collapseFour" class="collapse" data-parent="#accordion">
              <div class="card-body">
                <?php
                include "database/connect.php";

                $sql = "SELECT roadmap FROM schemeofstudy_intermediate WHERE department_id = 4";
                $result = $con->query($sql);

                if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                    if (!empty($row['roadmap'])) {
                ?>
                      <ul class="list_margin">
                        <li>
                          <a href="database/pdf/<?php echo $row['roadmap']; ?>" target="_blank">
                            Road Map
                          </a>
                        </li>
                      </ul>
                <?php
                    }
                  }
                }
                ?>
              </div>
            </div>
          </div>

          <!-- ================= GRADUATION ================= -->
          <div class="card">
            <div class="card-header" id="headingFive">
              <h2 class="mb-0">
                <button class="btn btn-link collapsed d-flex justify-content-between align-items-center"
                        data-toggle="collapse" data-target="#collapseFive">
                  FOR GRADUATION
                  <span class="fa-stack fa-sm">
                    <i class="fas fa-circle fa-stack-2x"></i>
                    <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                  </span>
                </button>
              </h2>
            </div>

            <div id="collapseFive" class="collapse" data-parent="#accordion">
              <div class="card-body">
                <?php
                $sql = "SELECT roadmap FROM schemeofstudy_graduation WHERE department_id = 4";
                $result = $con->query($sql);

                if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                    if (!empty($row['roadmap'])) {
                ?>
                      <ul class="list_margin">
                        <li>
                          <a href="admin/pdf/<?php echo $row['roadmap']; ?>" target="_blank">
                            Road Map
                          </a>
                        </li>
                      </ul>
                <?php
                    }
                  }
                }
                ?>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</div>

<?php include('main_footer.php'); ?>
