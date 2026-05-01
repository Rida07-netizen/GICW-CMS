<?php
include 'main_header.php'; 
echo '<link rel="stylesheet" type="text/css" href="main_css/ammara_style.css">';
?>

<br>

<div class="container">
    <h2 class="about-heading">MERIT LISTS</h2>
</div>

<div class="container">

    <div class="card-header about-heading-simple title_bar text-white">
        <section style="text-align:center;">SECOND MERIT LIST</section>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="text-align:center;">Title</th>
                <th style="text-align:center;">Download</th>
            </tr>
        </thead>
        <tbody>

<?php
include "config.php";

$sql = "SELECT 
            maritlist.marit_id, 
            maritlist.title,
            maritlist_category.MaritList_Category_name,
            maritlist.category, 
            maritlist.MaritList_file 
        FROM maritlist 
        LEFT JOIN maritlist_category 
            ON maritlist.category = maritlist_category.maritLis_category_id
        WHERE maritlist.category='2' 
        AND maritlist.title NOT IN ('Pre-Engineering', 'Pre-Medical', 'I.CS.','F.A')
        ORDER BY maritlist.marit_id DESC";

$result = mysqli_query($conn, $sql) or die(mysqli_error($conn));

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)) {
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
} else {
?>
        <tr>
            <td colspan="2" style="text-align:center;">
                <h4>NO Result Found.</h4>
            </td>
        </tr>
<?php
}
?>

        </tbody>
    </table>

    <br>

    <div>
        <a href="MeritListMain.php">
            ← Back
        </a>
    </div>

</div>

<?php
include 'main_footer.php';
?>
