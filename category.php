<?php include 'header.php'; ?>
<div id="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <!-- post-container -->
                <div class="post-container">
                    <?php
                    include "config.php";

                    if(isset($_GET['cid']) && is_numeric($_GET['cid'])){
                        $cat_id = (int)$_GET['cid'];

                        // Fetch category name
                        $sql1 = "SELECT category_name FROM category WHERE category_id = {$cat_id}";
                        $result1 = mysqli_query($conn, $sql1);
                        if(mysqli_num_rows($result1) > 0){
                            $row1 = mysqli_fetch_assoc($result1);
                            echo "<h2 class='page-heading'>".htmlspecialchars($row1['category_name'])."</h2>";
                        } else {
                            echo "<h2 class='page-heading'>Category Not Found</h2>";
                        }

                        // Pagination
                        $limit = 3;
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $offset = ($page - 1) * $limit;

                        // Only fetch **visible posts**
                        $sql = "SELECT post.post_id, post.title, post.description, post.post_date, post.author,
                                       category.category_name, user.username, post.category, post.post_img 
                                FROM post 
                                LEFT JOIN category ON post.category = category.category_id
                                LEFT JOIN user ON post.author = user.user_id
                                WHERE post.category = {$cat_id} AND post.status = 1
                                ORDER BY post.post_id DESC LIMIT {$offset}, {$limit}";

                        $result = mysqli_query($conn, $sql);
                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)){
                    ?>
                                <div class="post-content">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <a class="post-img" href="single.php?id=<?php echo $row['post_id']; ?>">
                                                <img src="admin/upload/<?php echo htmlspecialchars($row['post_img']); ?>" alt="" />
                                            </a>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="inner-content clearfix">
                                                <h3><a href='single.php?id=<?php echo $row['post_id']; ?>'><?php echo htmlspecialchars($row['title']); ?></a></h3>
                                                <div class="post-information">
                                                    <span>
                                                        <i class="fa fa-tags"></i>
                                                        <a href='category.php?cid=<?php echo (int)$row['category']; ?>'><?php echo htmlspecialchars($row['category_name']); ?></a>
                                                    </span>
                                                    <span>
                                                        <i class="fa fa-user"></i>
                                                        <a href='#'><?php echo htmlspecialchars($row['username']); ?></a>
                                                    </span>
                                                </div>
                                                <p class="description"><?php echo substr(htmlspecialchars($row['description']), 0, 230) . "..."; ?></p>
                                                <a class='read-more pull-right' href='single.php?id=<?php echo $row['post_id']; ?>'>read more</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                    <?php
                            }
                        } 
                        // If no visible posts, show nothing (or optionally a small message)
                        else {
                            echo "<div class='post-content'><h3>No Posts Found</h3></div>";
                        }
                    } else {
                        echo "<h3>Invalid Category ID</h3>";
                    }
                    ?>
                </div><!-- /post-container -->
            </div>
            <?php include 'sidebar.php'; ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
