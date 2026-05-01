<?php
include 'main_header.php';
echo '<link rel="stylesheet" type="text/css" href="main_css/ammara_style.css">';
?>

<style>
.prospectus-card{
    width: 100%;
    max-width: 260px;
    margin: 15px auto;
    border: 1px solid #ddd;
    padding: 10px;
    background: #fff;
    text-align: center;
}

.prospectus-year{
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 8px;
    color: #000;
}

.prospectus-img{
    width: 200px;
    height: 250px;
    object-fit: cover;
}
</style>

<br>

<div class="container-fluid">
    <div class="row">

        <!-- LEFT MENU -->
        <div class="col-sm-3">
            <div class="abtlink" id="abtlink">
                <h2 class="about-heading">ADMISSIONS</h2>
                <div class="list-group">
                    <a href="Admission.php" class="list-group-item list-group-item-action list">ADMISSION NOTICE</a>
                    <a href="Regulations.php" class="list-group-item list-group-item-action list">REGULATIONS</a>
                    <a href="MeritListMain.php" class="list-group-item list-group-item-action list">MERIT LIST</a>
                    <a href="Intermediate.php" class="list-group-item list-group-item-action list">INTERMEDIATE</a>
                    <a href="Graduate.php" class="list-group-item list-group-item-action list">GRADUATE</a>
                    <a href="Prospectus.php" class="list-group-item list-group-item-action active list"
                       style="background-color: rgb(2, 17, 59);">PROSPECTUS</a>
                    <a href="FeeStructure.php" class="list-group-item list-group-item-action list">FEE STRUCTURE</a>
                </div>
            </div>
        </div>

        <!-- RIGHT CONTENT -->
        <div class="col-sm-9">
            <h2 class="about-heading">PROSPECTUS</h2>

            <div class="row">

<?php
include "config.php";

$limit = 4;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

/* 🔒 USER SIDE → ONLY SHOW */
$sql = "SELECT * FROM prospectus
        WHERE status = 'show'
        ORDER BY id DESC
        LIMIT {$offset}, {$limit}";

$result = mysqli_query($conn, $sql) or die("Query Failed");

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>
                <div class="col-sm-6">
                    <div class="prospectus-card">

                        <div class="prospectus-year">
                            <?php echo htmlspecialchars($row['year']); ?>
                        </div>

                        <a href="admin/upload/<?php echo $row['prospectus_file']; ?>" target="_blank">
                            <img src="admin/upload/<?php echo $row['cover_page']; ?>" class="prospectus-img">
                        </a>

                    </div>
                </div>
<?php
    }
}else{
    echo "<h4>No Prospectus Available</h4>";
}
?>

            </div>

            <!-- PAGINATION -->
            <div class="container" style="width:100%">
<?php
$sql1 = "SELECT COUNT(*) AS total FROM prospectus WHERE status='show'";
$res1 = mysqli_query($conn, $sql1);
$data = mysqli_fetch_assoc($res1);

$total_records = $data['total'];
$total_page = ceil($total_records / $limit);

if($total_page > 1){
    echo "<ul class='pagination admin-pagination'>";

    if($page > 1){
        echo '<li><a href="prospectus.php?page='.($page - 1).'">Prev</a></li>';
    }

    for($i = 1; $i <= $total_page; $i++){
        $active = ($i == $page) ? "active" : "";
        echo '<li class="'.$active.'"><a href="prospectus.php?page='.$i.'">'.$i.'</a></li>';
    }

    if($page < $total_page){
        echo '<li><a href="prospectus.php?page='.($page + 1).'">Next</a></li>';
    }

    echo "</ul>";
}
?>
            </div>

        </div>
    </div>
</div>

<?php include 'main_footer.php'; ?>
