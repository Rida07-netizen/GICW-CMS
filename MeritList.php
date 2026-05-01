<?php
include 'main_header.php'; 
echo '<link rel="stylesheet" type="text/css" href="main_css/ammara_style.css">';
?>

<!------------------------------------content---------------------------------->
<br>

<div class="container">
    <h2 class="about-heading">MERIT LISTS</h2>
</div>

<div class="container">

<div class="card-header about-heading-simple title_bar text-white">
<section style="text-align:center;">FIRST MERIT LIST</section>
</div>

<table class="table table-bordered">

<tr>
<th style="text-align:center;">Program</th>
<th style="text-align:center;">Download</th>
</tr>

<?php
include "config.php";

$sql = "SELECT maritlist.marit_id, maritlist.title,
maritlist_category.maritlist_category_name,
maritlist.category, maritlist.MaritList_file 

FROM maritlist

LEFT JOIN maritlist_category 
ON maritlist.category = maritlist_category.MaritLis_category_id

WHERE maritlist.category='1'
AND title NOT IN ('Pre-Engineering','Pre-Medical','I.CS.','F.A')

ORDER BY maritlist.marit_id DESC";

$result = mysqli_query($conn,$sql) or die("Query Failed");

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td style="text-align:center;">
<?php echo $row['title']; ?>
</td>

<td style="text-align:center;">
<a href="admin/upload/<?php echo $row['MaritList_file']; ?>" target="_blank">
Download
</a>
</td>

</tr>

<?php
}

}else{

echo "<tr><td colspan='2' style='text-align:center;'>No Merit List Found</td></tr>";

}
?>

</table>

<br>

<div>
<a href="MeritListMain.php" class="btn btn-primary">⬅ Back</a>
</div>

</div>

<!---------------------------------- Footer---------------------------------->

<?php
include 'main_footer.php';
?>