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
                    <a href="AnnualDatesheet.php" style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action active list">Date Sheet</a>
                    <a href="AnnualSyllabus.php" class="list-group-item list-group-item-action list">Syllabus</a>
                    <a href="AnnualModalPapers.php" class="list-group-item list-group-item-action list">Model Papers</a>
                    <a href="AnnualResults.php" class="list-group-item list-group-item-action list">Results</a>
                </div>
            </div>
        </div>

        <div class="col-sm-9">
            <div class="abtdetail" id="abtdetail">
                <h2 class="about-heading">DATE SHEET FOR ANNUAL SYSTEM</h2>   
            </div>

<?php
include "config.php";

// Only fetch rows where status = 'show'
$sql = "SELECT id, Title, AnnualDatesheet_file 
        FROM AnnualDatesheet 
        WHERE status='show'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql) or die("Query Failed.");

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){ 
?>
            <div class="Datesheet">
                <ul type="square">
                    <li class="list_margin" type="disc">
                        <a href="admin/upload/<?php echo $row['AnnualDatesheet_file']; ?>" target="_blank">
                            <?php echo $row['Title']; ?>
                        </a>
                    </li>    
                </ul>
            </div>
<?php
    }
} else {
    echo "<h3>No Datesheet Found.</h3>";
}
?>
        </div>
    </div>
</div>

<!---------------------------------- Footer---------------------------------->
<?php include 'main_footer.php'; ?>
