<div id="sidebar" class="col-md-4">
    <!-- search box -->
    <div class="search-box-container">
        <h4>Search</h4>
        <form class="search-post" action="search.php" method="GET">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search .....">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-danger">Search</button>
                </span>
            </div>
        </form>
    </div>
    <!-- /search box -->

    <!-- recent posts box -->
    <div class="recent-post-container">
        <h4>Latest News</h4>
        <?php
        include "config.php";
        $limit = 3;

        // ✅ Only fetch posts that are visible (status = 1)
        $sql = "SELECT post.post_id, post.title, post.post_date,
                       category.category_name, post.category, post.post_img 
                FROM post 
                LEFT JOIN category ON post.category = category.category_id
                WHERE post.status = 1
                ORDER BY post.post_id DESC
                LIMIT {$limit}";

        $result = mysqli_query($conn, $sql) or die("Query Failed. Recent Post");

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
                <div class="recent-post">
                    <a class="post-img" href="single.php?id=<?php echo $row['post_id']; ?>">
                        <?php if(!empty($row['post_img']) && file_exists("admin/upload/".$row['post_img'])) { ?>
                            <img src="admin/upload/<?php echo htmlspecialchars($row['post_img']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" />
                        <?php } ?>
                    </a>
                    <div class="post-content">
                        <h5>
                            <a href='single.php?id=<?php echo $row['post_id']; ?>'>
                                <?php echo htmlspecialchars($row['title']); ?>
                            </a>
                        </h5>
                        <span>
                            <i class="fa fa-tags" aria-hidden="true"></i>
                            <a href='category.php?cid=<?php echo (int)$row['category']; ?>'>
                                <?php echo htmlspecialchars($row['category_name']); ?>
                            </a>
                        </span>
                        <a class="read-more" href='single.php?id=<?php echo $row['post_id']; ?>'>read more</a>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "<p>No recent posts available.</p>";
        }
        ?>
    </div>
    <!-- /recent posts box -->
</div>
