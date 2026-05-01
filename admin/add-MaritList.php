<?php
ob_start();              // ⭐ HEADER ERROR FIX
session_start();
include "config.php";

/* ================= INSERT MERIT LIST ================= */
if(isset($_POST['submit'])){
    $title    = mysqli_real_escape_string($conn, $_POST['title']);
    $category = (int) $_POST['category'];
    $author   = (int) $_SESSION['user_id'];
    $date     = mysqli_real_escape_string($conn, $_POST['date']);
    $status   = 1;

    $sql = "INSERT INTO maritlist (title, category, author, date, status) 
            VALUES ('$title', $category, $author, '$date', $status)";

    if(mysqli_query($conn, $sql)){
        header("Location: maritlist.php");
        exit;
    } else {
        die("Insert Failed: " . mysqli_error($conn));
    }
}

/* ================= FETCH CATEGORIES ================= */
$cat_sql = "SELECT maritLis_category_id, MaritList_Category_name 
            FROM MaritList_category 
            ORDER BY MaritList_Category_name ASC";
$cat_result = mysqli_query($conn, $cat_sql);

/* ================= HEADER ================= */
include "header.php";
?>

<div id="admin-content">
<div class="container">

<h1 class="admin-heading">Add Merit List</h1>

<form action="" method="POST">

    <!-- TITLE -->
    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" class="form-control" placeholder="e.g. BS Computer Science – 1st Merit List 2025" required>
    </div>

    <!-- CATEGORY -->
    <div class="form-group">
        <label>Category</label>
        <select name="category" class="form-control" required>
            <option value="">Select Category</option>

            <?php
            if(mysqli_num_rows($cat_result) > 0){
                while($cat = mysqli_fetch_assoc($cat_result)){
            ?>
                <option value="<?php echo $cat['maritLis_category_id']; ?>">
                    <?php echo $cat['MaritList_Category_name']; ?>
                </option>
            <?php
                }
            } else {
                echo "<option value=''>No Category Found</option>";
            }
            ?>
        </select>
    </div>

    <!-- DATE -->
    <div class="form-group">
        <label>Date</label>
        <input type="date" name="date" class="form-control" required>
    </div>

    <!-- SAVE -->
    <input type="submit" name="submit" value="Save" class="btn btn-primary">

</form>

</div>
</div>

<?php include "footer.php"; ?>
<?php ob_end_flush(); ?>
