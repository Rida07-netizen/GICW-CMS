<?php
include 'main_header.php';
?>
<link rel="stylesheet" href="main_css\ammara_style.css">

<br>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-3">
            <div class="abtlink" id="abtlink">
                <h2 class="about-heading">SEMESTER SYSTEM</h2>
                <div class="list-group">
                    <a href="SemesterExaminations.php" class="list-group-item list-group-item-action list">Rules</a>
                    <a href="SemesterDatesheet.php" class="list-group-item list-group-item-action list">Date Sheet</a>
                    <a href="SemesterScheme.php" style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action list active">Scheme of Studies</a>
                </div>
            </div>
        </div>

        <div class="col-sm-9">
            <div class="abtdetail" id="abtdetail">
                <h2 class="about-heading">SEMESTER SYSTEM SCHEME OF STUDIES</h2>   
            </div>

<?php
include "config.php";

// ✅ Only fetch schemes with status='show'
$sql = "SELECT id, Title, sem_SchemeOfStudy_file 
        FROM sem_SchemeOfStudy 
        WHERE status='show'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql) or die("Query Failed.");

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){ 
?>
            <div class="Datesheet">
                <ul type="square">
                    <li class="list_margin" type="disc">
                        <a href="admin/upload/<?php echo $row['sem_SchemeOfStudy_file']; ?>" target="_blank">
                            <?php echo $row['Title']; ?>
                        </a>
                    </li>
                </ul>
            </div>
<?php
    }
} else {
    echo "<h3>No Scheme Found.</h3>";
}
?>

        </div>
    </div>
</div>

<?php include 'main_footer.php'; ?>
