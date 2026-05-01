<?php 
include 'main_header.php';
echo '<link rel="stylesheet" type="text/css" href="main_css\ammara_style.css">';
?>
<div class="container">
<div class="row"> 
    <div class=" col-md-3"  >
        <h3  class="about-heading"><strong>Quick Links</strong></h3>
        <div class="list-group"> 
            <a href="home_images\coming up.PNG" class="list">Time Table</a>
            <a href="Downloads.php1"  class="list">Downloads</a>
            <a href="Scholarship.php"  class="list">Scholarship</a>
            <a href="gallery.php" class="list">Life @ GICW</a>
            <a href="home_images\coming up.PNG" class="list">Tenders</a> 
        </div>       
    </div>

    <div class="col-sm-9" >
        <h2 class="about-heading">College Magazine</h2>
        <div class="container" style="width:100%">
            <div class="row">
<?php
include "config.php";
$limit = 4;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// ✅ Only fetch magazines that are 'show'
$sql = "SELECT id, year, magazine_file, Cover_page 
        FROM magazine 
        WHERE status='show'
        ORDER BY id DESC 
        LIMIT {$offset}, {$limit}";

$result = mysqli_query($conn, $sql) or die("Query Failed.");

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){ 
?>
    <div class="col-sm-6 Datesheet">  
        <center><h4><?php echo $row['year']; ?></h4></center>
        <hr>
        <a href="admin/upload/<?php echo $row['magazine_file']; ?>" target="_blank">
            <img src="admin/upload/<?php echo $row['Cover_page']; ?>" style="width:200px;height:250px">
        </a>
        <hr>
    </div>
<?php
    }
} else {
    echo "<h3>No Magazine Found.</h3>";
}
?>
            </div>
        </div>

        <div class="container" style="width:100%">
<?php
// Pagination for user-side
$sql1 = "SELECT COUNT(*) AS total FROM magazine WHERE status='show'";
$res1 = mysqli_query($conn, $sql1) or die("Query Failed.");
$data = mysqli_fetch_assoc($res1);

$total_records = $data['total'];
$total_page = ceil($total_records / $limit);

echo "<ul class='pagination admin-pagination'>";
if($page > 1){
    echo '<li><a href="magazine.php?page='.($page-1).'">Prev</a></li>';
}

for($i=1; $i <= $total_page; $i++){
    $active = ($i == $page) ? "active" : "";
    echo '<li class="'.$active.'"><a href="magazine.php?page='.$i.'">'.$i.'</a></li>';
}

if($page < $total_page){
    echo '<li><a href="magazine.php?page='.($page+1).'">Next</a></li>';
}
echo "</ul>";
?>
        </div>
    </div>
</div>
</div>

<?php include 'main_footer.php'; ?>
