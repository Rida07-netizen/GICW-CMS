<?php
include 'main_header.php';
?>
<link rel="stylesheet" href="main_css/ammara_style.css">

<!------------------------------------content---------------------------------->
<br>
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-3">
            <div class="abtlink" id="abtlink">
                <h2 class="about-heading">ANNUAL SYSTEM</h2>
                <div class="list-group">
                    <a href="AnnualExamination.php" class="list-group-item list-group-item-action list">Rules</a>
                    <a href="AnnualDatesheet.php" class="list-group-item list-group-item-action list">Date Sheet</a>
                    <a href="AnnualSyllabus.php" style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action active list">Syllabus</a>
                    <a href="AnnualModalPapers.php" class="list-group-item list-group-item-action list">Model Papers</a>
                    <a href="AnnualResults.php" class="list-group-item list-group-item-action list">Results</a>
                </div>
            </div>
        </div>

        <div class="col-sm-9">
            <div class="abtdetail" id="abtdetail">
                <h2 class="about-heading">SYLLABUS</h2>
            </div><br>

            <span id="accordion" class="myaccordion">

                <!-- F.A / F.Sc -->
                <div class="card">
                    <div class="card-header" id="headingFA">
                        <h2 class="mb-0">
                            <button class="d-flex align-items-center justify-content-between btn btn-link collapsed"
                                    data-toggle="collapse" data-target="#collapseFA" aria-expanded="false" aria-controls="collapseFA">
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;F.A. / F.Sc
                                <span class="fa-stack fa-2x">
                                    <i class="fas fa-circle fa-stack-2x"></i>
                                    <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                                </span>
                            </button>
                        </h2>
                    </div>

                    <div id="collapseFA" class="collapse" aria-labelledby="headingFA" data-parent="#accordion">
                        <div class="card-body">
                            <div class="container" style="width:100%">
                                <div class="row">
                                    <?php
                                    include "config.php";

                                    // Only show records with status = 'show'
                                    $sql = "SELECT * FROM annualsyllbus WHERE status='show' ORDER BY id ASC";
                                    $result = mysqli_query($conn, $sql) or die("Query Failed: " . mysqli_error($conn));

                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                    ?>
                                            <div class="col-sm-6 Datesheet">
                                                <ul type="square">
                                                    <li class="list_margin" type="disc">
                                                        <a href="admin/upload/<?php echo $row['AnnualSyllbus_file']; ?>" target="_blank">
                                                            <?php echo $row['Title']; ?>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                    <?php
                                        }
                                    } else {
                                        echo "<h3>No F.A/F.Sc Syllabus Found.</h3>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- B.A / B.Sc -->
                <div class="card">
                    <div class="card-header" id="headingBA">
                        <h2 class="mb-0">
                            <button class="d-flex align-items-center justify-content-between btn btn-link collapsed"
                                    data-toggle="collapse" data-target="#collapseBA" aria-expanded="false" aria-controls="collapseBA">
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;B.A. / B.Sc
                                <span class="fa-stack fa-2x">
                                    <i class="fas fa-circle fa-stack-2x"></i>
                                    <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                                </span>
                            </button>
                        </h2>
                    </div>

                    <div id="collapseBA" class="collapse" aria-labelledby="headingBA" data-parent="#accordion">
                        <div class="card-body">
                            <div class="container" style="width:100%">
                                <div class="row">
                                    <?php
                                    // Only show records with status = 'show'
                                    $sql = "SELECT * FROM annualsyllbus_ba_bsc WHERE status='show' ORDER BY id ASC";
                                    $result = mysqli_query($conn, $sql) or die("Query Failed: " . mysqli_error($conn));

                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                    ?>
                                            <div class="col-sm-6 Datesheet">
                                                <ul type="square">
                                                    <li class="list_margin" type="disc">
                                                        <a href="admin/upload/<?php echo $row['annualsyllbus_ba_bsc_file']; ?>" target="_blank">
                                                            <?php echo $row['Title']; ?>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                    <?php
                                        }
                                    } else {
                                        echo "<h3>No B.A/B.Sc Syllabus Found.</h3>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </span>

        </div>
    </div>
</div>

</div>
</div>
<!---------------------------------- Footer---------------------------------->
<?php include 'main_footer.php'; ?>
