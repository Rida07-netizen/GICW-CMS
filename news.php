<?php include 'main_header.php'; ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap');

:root {
    --maroon: #3d1a1a;
    --coral: #ff7261;
    --navy: #02113b;
    --cream: #fdf6f0;
    --light: #f4f6fb;
}

/* ===== PAGE ===== */
.news-page {
    background: var(--light);
    min-height: 100vh;
    padding-bottom: 80px;
    font-family: 'DM Sans', sans-serif;
}

/* ===== HERO ===== */
.news-hero {
    background: var(--navy);
    padding: 30px 40px 25px; /* was 60px 40px 50px */
    text-align: center;
    position: relative;
    overflow: hidden;
}

.news-hero::before {
    content: '';
    position: absolute;
    top: -80px; right: -60px;
    width: 300px; height: 300px;
    border-radius: 50%;
    background: rgba(255,114,97,0.1);
}

.news-hero::after {
    content: '';
    position: absolute;
    bottom: -80px; left: -40px;
    width: 220px; height: 220px;
    border-radius: 50%;
    background: rgba(255,255,255,0.04);
}

.news-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 38px; /* was 52px */
    font-weight: 900;
    color: #fff;
    margin: 0 0 8px; /* was 0 0 10px */
    letter-spacing: -1px;
    position: relative;
    z-index: 1;
}

.news-hero h1 span { color: var(--coral); }

.news-hero p {
    color: rgba(255,255,255,0.5);
    font-size: 14px;
    font-weight: 300;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin: 0;
    position: relative;
    z-index: 1;
}

.hero-line {
    width: 50px; height: 3px; /* width was 60px */
    background: var(--coral);
    margin: 12px auto 0; /* was 18px auto 0 */
    position: relative; z-index: 1;
}

/* ===== GRID ===== */
.news-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    max-width: 1280px;
    margin: 50px auto 0;
    padding: 0 40px;
}

/* ===== CARD ===== */
.news-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(2,17,59,0.08);
    transition: transform 0.35s ease, box-shadow 0.35s ease;
    display: flex;
    flex-direction: column;
    text-decoration: none !important;
}

.news-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 55px rgba(2,17,59,0.14);
}

/* Image */
.news-card-img {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.news-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
    display: block;
}

.news-card:hover .news-card-img img {
    transform: scale(1.07);
}

.news-card-img .overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(2,17,59,0.6) 0%, transparent 60%);
    opacity: 0;
    transition: opacity 0.35s;
}

.news-card:hover .news-card-img .overlay { opacity: 1; }

/* Category badge */
.news-cat-badge {
    position: absolute;
    top: 14px; left: 14px;
    background: var(--coral);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
    letter-spacing: 1px;
    text-transform: uppercase;
    z-index: 2;
}

/* Body */
.news-card-body {
    padding: 22px 22px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.news-card-body h3 {
    font-family: 'DM Sans', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: var(--navy);
    margin: 0 0 10px;
    line-height: 1.45;
    border: none !important;
    padding: 0 !important;
    text-transform: none !important;
    letter-spacing: 0 !important;
}

.news-card-body h3 a {
    color: var(--navy);
    text-decoration: none;
    transition: color 0.2s;
}

.news-card-body h3 a:hover { color: var(--coral); }

.news-card-meta {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 12px;
}

.news-card-meta span {
    font-size: 12px;
    color: #999;
    display: flex;
    align-items: center;
    gap: 5px;
}

.news-card-meta span i { color: var(--coral); font-size: 11px; }

.news-card-body p {
    font-size: 13.5px;
    color: #666;
    line-height: 1.7;
    margin: 0 0 18px;
    flex: 1;
}

.read-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    color: var(--coral);
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-top: 1px solid #f0f0f0;
    padding-top: 14px;
    transition: gap 0.2s, color 0.2s;
}

.news-card:hover .read-more-btn { gap: 10px; }

/* ===== EMPTY ===== */
.news-empty {
    grid-column: 1/-1;
    text-align: center;
    padding: 80px 20px;
    color: #aaa;
    font-size: 16px;
}

/* ===== PAGINATION ===== */
.pagination-wrap {
    display: flex;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 50px;
    padding: 0 20px;
}

.pagination-wrap a,
.pagination-wrap span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 42px;
    height: 42px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.25s;
    border: 2px solid transparent;
}

.pagination-wrap a {
    background: #fff;
    color: var(--navy);
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    border-color: #e8e8e8;
    padding: 0 6px;
}

.pagination-wrap a:hover {
    background: var(--coral);
    color: #fff;
    border-color: var(--coral);
    transform: translateY(-2px);
}

.pagination-wrap span.active-pg {
    background: var(--maroon);
    color: #fff;
    border-color: var(--maroon);
}

.pagination-wrap a.prev-next { padding: 0 16px; font-size: 13px; }

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
    .news-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 640px) {
    .news-grid { grid-template-columns: 1fr; padding: 0 20px; }
    .news-hero h1 { font-size: 36px; }
}
</style>

<div class="news-page">

    <!-- HERO -->
    <div class="news-hero">
        <h1>Latest <span>News</span></h1>
        <p>Updates & Events from GIGCW</p>
        <div class="hero-line"></div>
    </div>

    <?php
    include "config.php";
    $limit  = 9;
    $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    $sql = "SELECT post_id, title, description, post_date, post_img, author, category
            FROM post
            WHERE status = 1
            ORDER BY post_id DESC
            LIMIT {$offset}, {$limit}";

    $result = mysqli_query($conn, $sql) or die("Query Failed.");
    ?>

    <div class="news-grid">
    <?php
    if (mysqli_num_rows($result) > 0):
        while ($row = mysqli_fetch_assoc($result)):
            $id    = (int)$row['post_id'];
            $title = htmlspecialchars($row['title']);
            $cat   = htmlspecialchars(!empty($row['category']) ? $row['category'] : 'General');
            $desc  = htmlspecialchars(substr(strip_tags($row['description']), 0, 130)) . '...';
            $img   = !empty($row['post_img']) ? 'admin/upload/'.htmlspecialchars($row['post_img']) : 'image/slider2.jpg';
    ?>
        <div class="news-card">
            <div class="news-card-img">
                <span class="news-cat-badge"><?php echo $cat; ?></span>
                <img src="<?php echo $img; ?>" alt="<?php echo $title; ?>" onerror="this.src='image/slider2.jpg'">
                <div class="overlay"></div>
            </div>
            <div class="news-card-body">
                <div class="news-card-meta">
                    <span><i class="fa fa-user"></i> Admin</span>
                    <span><i class="fa fa-tags"></i> <?php echo $cat; ?></span>
                </div>
                <h3><a href="post-detail.php?id=<?php echo $id; ?>"><?php echo $title; ?></a></h3>
                <p><?php echo $desc; ?></p>
                <a class="read-more-btn" href="post-detail.php?id=<?php echo $id; ?>">Read More &#8594;</a>
            </div>
        </div>
    <?php
        endwhile;
    else:
    ?>
        <div class="news-empty"><p>No news found.</p></div>
    <?php endif; ?>
    </div>

    <?php
    $sql1       = "SELECT COUNT(*) AS total FROM post WHERE status = 1";
    $res1       = mysqli_query($conn, $sql1);
    $row1       = mysqli_fetch_assoc($res1);
    $total_page = ceil($row1['total'] / $limit);

    if ($total_page > 1):
    ?>
    <div class="pagination-wrap">
        <?php if ($page > 1): ?>
            <a class="prev-next" href="news.php?page=<?php echo $page-1; ?>">&#8592; Prev</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_page; $i++): ?>
            <?php if ($i == $page): ?>
                <span class="active-pg"><?php echo $i; ?></span>
            <?php else: ?>
                <a href="news.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $total_page): ?>
            <a class="prev-next" href="news.php?page=<?php echo $page+1; ?>">Next &#8594;</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div>

<?php include 'main_footer.php'; ?>