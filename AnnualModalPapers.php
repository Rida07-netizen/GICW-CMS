<?php
include 'main_header.php';
?>
<link rel="stylesheet" href="main_css\ammara_style.css">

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
                    <a href="AnnualSyllabus.php" class="list-group-item list-group-item-action list">Syllabus</a>
                    <a href="AnnualModalPapers.php" style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action active list">Model Papers</a>
                    <a href="AnnualResults.php" class="list-group-item list-group-item-action list">Results</a>
                </div>
            </div>
        </div>

        <div class="col-sm-9">
            <div class="abtdetail" id="abtdetail">
                <h2 class="about-heading">ANNUAL MODAL PAPERS F.A/F.Sc</h2>
            </div>
            <br>

            <div class="Datesheet">
                <ul type="square">
                <?php
                include "config.php";

                // Only fetch papers that are 'show'
                $sql = "SELECT * FROM AnnualModalPapers_fa_fsc WHERE status='show' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql) or die("Query Failed: " . mysqli_error($conn));

                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        echo '<li class="list_margin"><a href="admin/upload/'.$row['AnnualModalPapers_fa_fsc_file'].'" target="_blank">'.$row['Title'].'</a></li>';
                    }
                } else {
                    echo "<h3>No Papers Found.</h3>";
                }
                ?>
                </ul>
            </div>

        </div>
    </div>
</div>

<?php include 'main_footer.php'; ?>
