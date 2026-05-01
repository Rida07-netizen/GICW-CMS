<?php include('main_header.php'); ?>
<link rel="stylesheet" href="main_css/sumara-css.css" />
<br>

<div class="container-fluid">
    <div class="row content-margin">

        <!-- Sidebar -->
        <div class="col-sm-3">
            <div class="abtlink" id="abtlink">
                <h6 class="about-heading">Faculty of Sciences</h6>
                <div class="list-group">
                    <a href="dept_zoology.php" class="list-group-item list-group-item-action list">Introduction</a>
                    <!-- <a href="zoology_vision_mission.php" class="list-group-item list-group-item-action list"> Vision & Mission</a> -->
                    <a href="zoology_scheme_of_study.php" style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action active list">Scheme of studies</a>
                    <a href="Admission.php" class="list-group-item list-group-item-action list">Admission</a>
                    <a href="zoology_faculty_profile.php" class="list-group-item list-group-item-action list">Faculty Profiles</a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-sm-9">
            <div class="abtdetail" id="abtdetail">
                <h2 class="about-heading">SCHEME OF STUDIES</h2>

                <!-- Intermediate Scheme -->
                <span id="accordion" class="myaccordion">
                    <div class="card">
                        <div class="card-header" id="headingFour">
                            <h2 class="mb-0">
                                <button class="d-flex align-items-center justify-content-between btn btn-link collapsed"
                                        data-toggle="collapse" data-target="#collapseFour"
                                        aria-expanded="false" aria-controls="collapseFour">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;FOR INTERMEDIATE
                                    <span class="fa-stack fa-sm">
                                        <i class="fas fa-circle fa-stack-2x"></i>
                                        <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                                    </span>
                                </button>
                            </h2>
                        </div>
                        <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
                            <div class="card-body">
                                <?php
                                include "database/connect.php";
                                $sql = "SELECT * FROM schemeofstudy_intermediate WHERE department_id=5";
                                $result = $con->query($sql);
                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                ?>
                                <ul class="list_margin">
                                    <li type="disc">
                                        <a href="admin/pdf/<?php echo $row['roadmap']; ?>">Road Map</a>
                                    </li>
                                </ul>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- Graduation Scheme -->
                    <div class="card">
                        <div class="card-header" id="headingFive">
                            <h2 class="mb-0">
                                <button class="d-flex align-items-center justify-content-between btn btn-link collapsed"
                                        data-toggle="collapse" data-target="#collapseFive"
                                        aria-expanded="false" aria-controls="collapseFive">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;FOR GRADUATION
                                    <span class="fa-stack fa-sm">
                                        <i class="fas fa-circle fa-stack-2x"></i>
                                        <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                                    </span>
                                </button>
                            </h2>
                        </div>
                        <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion">
                            <div class="card-body">
                                <?php
                                include "database/connect.php";
                                $sql = "SELECT * FROM schemeofstudy_graduation WHERE department_id=5";
                                $result = $con->query($sql);
                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                ?>
                                <ul class="list_margin">
                                    <li type="disc">
                                        <a href="admin/pdf/<?php echo $row['roadmap']; ?>">Road Map</a>
                                    </li>
                                </ul>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </span>

                <script>
                    var acc = document.getElementsByClassName("accordion");
                    var i;
                    for (i = 0; i < acc.length; i++) {
                        acc[i].addEventListener("click", function() {
                            this.classList.toggle("active");
                            var panel = this.nextElementSibling;
                            if (panel.style.maxHeight) {
                                panel.style.maxHeight = null;
                            } else {
                                panel.style.maxHeight = panel.scrollHeight + "px";
                            }
                        });
                    }
                </script>

            </div>
        </div>

    </div>
</div>

<?php include('main_footer.php'); ?>
