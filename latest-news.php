<div id="sidebar">
    <!-- recent posts box -->
    <div class="recent-post-container">
        <div class="list-group">
            <a class="active list" href="news.php" style="color:white; font-size: 16px; background-color: rgb(2, 17, 59);">Latest News</a>
        </div>

        <?php
        include "config.php";

        $limit = 2;

        // Only fetch posts with status = 1 (SHOW)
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
                    <a class="post-img" href="single.php?id=<?php echo (int)$row['post_id']; ?>">
                        <img src="admin/upload/<?php echo htmlspecialchars($row['post_img']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" />
                    </a>
                    <div class="post-content">
                        <h5>
                            <a href='single.php?id=<?php echo (int)$row['post_id']; ?>'>
                                <?php echo htmlspecialchars($row['title']); ?>
                            </a>
                        </h5>
                        <span>
                            <i class="fa fa-tags" aria-hidden="true"></i>
                            <a href='category.php?cid=<?php echo (int)$row['category']; ?>'>
                                <?php echo htmlspecialchars($row['category_name']); ?>
                            </a>
                        </span>
                        <span>
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                            <?php echo date("d M Y", strtotime($row['post_date'])); ?>
                        </span>
                        <a class="read-more" href='single.php?id=<?php echo (int)$row['post_id']; ?>'>read more</a>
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
