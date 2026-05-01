<?php
include 'main_header.php';
?>
<link rel="stylesheet" href="main_css\ammara_style.css">
<!------------------------------------content---------------------------------->
<br>
<div class="container-fluid">
    <div class="row">
        <div class=" col-sm-3 ">
            <div class="abtlink" id="abtlink">
                <h2 class="about-heading">ADMISSIONS</h2>
                <div class="list-group">
                    <a href="Admission.php" class="list-group-item list-group-item-action  list">ADMISSION NOTICE</a>
                    <a href="Regulations.php" class="list-group-item list-group-item-action list">REGULATIONS</a>
                    <a href="MeritListMain.php" style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action active list">MERIT LIST</a>
                    <a href="Intermediate.php" class="list-group-item list-group-item-action  list">INTERMEDIATE</a>
                    <a href="Graduate.php" class="list-group-item list-group-item-action list">GRADUATE</a>
                    <a href="Prospectus.php" class="list-group-item list-group-item-action list">PROSPECTUS</a>
                    <a href="FeeStructure.php" class="list-group-item list-group-item-action list">FEE STRUCTURE</a>
                </div>
            </div>
        </div>
        <div class="col-sm-9">
            <span class="about-heading">MERIT LISTS</span>
            <div class="card-header text-white" style="background-color: rgb(2, 17, 59);">
                <section class="about-heading-simple" style="text-align:center;">GICW Merit Lists for Intermediate and Under Graduate Programs</section>
            </div>
            <br>
            <div class="link-color about-heading-simple">
                <i class='fas fa-arrow-right'></i><a href="MeritList.php"> Undergraduate Programs First Merit List</a>
                <br>
                <i class='fas fa-arrow-right'></i> <a href="2ndMeritList.php">Undergraduate Programs Second Merit List</a>
                <br>
                <i class='fas fa-arrow-right'></i> <a href="3rdMeritList.php">Undergraduate Programs Third Merit List</a>
                <br>
                <i class='fas fa-arrow-right'></i> <a href="Pre-EngineeringMeritList.php">Merit List For F.Sc.(Pre-Engineering)</a>
                <br>
                <i class='fas fa-arrow-right'></i> <a href="pre_medicalMeritList.php">Merit List For F.Sc.(Pre-Medical)</a>
                <br>
                <i class='fas fa-arrow-right'></i> <a href="ICSMeritList.php">Merit List For I.CS.</a>
                <br>
                <i class='fas fa-arrow-right'></i> <a href="FAMeritList.php">Merit List For F.A</a>
                <br>

            </div><br>

        </div>
    </div>

</div>
</div>
<!---------------------------------- Footer---------------------------------->
<?php include 'main_footer.php'; ?>