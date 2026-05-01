<?php include 'header.php'; ?>

<div id="main-content">
<div class="container">
<div class="row">

<div class="col-md-8">
<div class="post-container single-post">

<?php
include "config.php";

if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $post_id = (int)$_GET['id'];

    // Show only active posts
    $sql = "SELECT post.*, category.category_name, user.username
            FROM post
            LEFT JOIN category ON post.category = category.category_id
            LEFT JOIN user ON post.author = user.user_id
            WHERE post.post_id = {$post_id} AND post.status = 1";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
?>

<div class="post-content">

<h3><?php echo htmlspecialchars($row['title']); ?></h3>

<div class="post-information">
    <span>
        <i class="fa fa-tags"></i>
        <a href="category.php?cid=<?php echo $row['category']; ?>">
            <?php echo htmlspecialchars($row['category_name']); ?>
        </a>
    </span>
    <span>
        <i class="fa fa-user"></i>
        <?php echo htmlspecialchars($row['username']); ?>
    </span>
    <span>
        <i class="fa fa-calendar"></i>
        <?php echo date("d M Y", strtotime($row['post_date'])); ?>
    </span>
</div>

<!-- ================= EVENT IMAGE SLIDER (CLICKABLE) ================= -->
<div class="event-slider">

<?php
$img_sql = "SELECT image_name FROM event_images WHERE post_id = {$post_id}";
$img_result = mysqli_query($conn,$img_sql);
$count = 0;

if(mysqli_num_rows($img_result) > 0){
    while($img = mysqli_fetch_assoc($img_result)){
        $active = ($count == 0) ? "active" : "";
?>
        <a href="gallery.php?post_id=<?php echo $post_id; ?>" class="event-slide <?php echo $active; ?>">
            <img src="admin/upload/<?php echo htmlspecialchars($img['image_name']); ?>" alt="Event Image">
            <span class="view-gallery">View Gallery</span>
        </a>
<?php
        $count++;
    }
}else{
    echo "<p style='color:red'>No event images available</p>";
}
?>

</div>

<p class="description">
<?php echo nl2br(htmlspecialchars($row['description'])); ?>
</p>

</div>

<?php
    } else {
        echo "<h3>Post not available</h3>";
    }
}
?>

</div>
</div>

<?php include 'sidebar.php'; ?>

</div>
</div>
</div>

<?php include 'footer.php'; ?>

<!-- ================= CSS ================= -->
<style>
.event-slider{
    position: relative;
    width: 100%;
    height: 380px;
    overflow: hidden;
    margin: 20px 0;
    border-radius: 8px;
}

.event-slide{
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity 1.5s ease-in-out;
    display: block;
    cursor: pointer;
}

.event-slide.active{
    opacity: 1;
    z-index: 1;
}

.event-slide img{
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.view-gallery{
    position: absolute;
    bottom: 15px;
    right: 15px;
    background: rgba(0,0,0,0.7);
    color: #fff;
    padding: 8px 14px;
    font-size: 14px;
    border-radius: 4px;
}
</style>

<!-- ================= JS (FADE SLIDER) ================= -->
<script>
let slides = document.querySelectorAll(".event-slide");
let index = 0;

function showFadeSlide(){
    slides.forEach(slide => slide.classList.remove("active"));
    slides[index].classList.add("active");
    index = (index + 1) % slides.length;
}

if(slides.length > 1){
    setInterval(showFadeSlide, 4000);
}
</script>
