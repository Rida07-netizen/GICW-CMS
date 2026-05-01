<?php include 'main_header.php'; ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap');

:root {
    --maroon: #3d1a1a;
    --coral: #ff7261;
    --navy: #02113b;
    --cream: #fdf6f0;
    --card-bg: #ffffff;
    --shadow: 0 10px 40px rgba(61,26,26,0.12);
}

/* ===== PAGE WRAPPER ===== */
.gallery-page {
    background: var(--cream);
    min-height: 100vh;
    padding-bottom: 80px;
    font-family: 'DM Sans', sans-serif;
}

/* ===== HERO BANNER ===== */
.gallery-hero {
    background: var(--maroon);
    padding: 30px 40px 25px; /* was 60px 40px 50px */
    text-align: center;
    position: relative;
    overflow: hidden;
}

.gallery-hero::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 280px; height: 280px;
    border-radius: 50%;
    background: rgba(255,114,97,0.12);
}

.gallery-hero::after {
    content: '';
    position: absolute;
    bottom: -80px; left: -40px;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
}

.gallery-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 38px;
    font-weight: 900;
    color: #fff;
    margin: 0 0 8px;
    letter-spacing: -1px;
    position: relative;
    z-index: 1;
}

.gallery-hero h1 span {
    color: var(--coral);
}

.gallery-hero p {
    color: rgba(255,255,255,0.6);
    font-size: 15px;
    margin: 0;
    position: relative;
    z-index: 1;
    font-weight: 300;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.hero-line {
    width: 50px;
    height: 3px;
    background: var(--coral);
    margin: 12px auto 0;
    position: relative;
    z-index: 1;
}

/* ===== GRID ===== */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    max-width: 1280px;
    margin: 50px auto 0;
    padding: 0 40px;
}

/* ===== CARD ===== */
.gallery-card {
    background: var(--card-bg);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: transform 0.35s ease, box-shadow 0.35s ease;
    position: relative;
    display: block;
    text-decoration: none !important;
}

.gallery-card:hover {
    transform: translateY(-8px) scale(1.01);
    box-shadow: 0 20px 60px rgba(61,26,26,0.18);
}

.gallery-card-img {
    position: relative;
    overflow: hidden;
    height: 210px;
}

.gallery-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
    display: block;
}

.gallery-card:hover .gallery-card-img img {
    transform: scale(1.08);
}

/* Overlay on hover */
.gallery-card-img .overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(61,26,26,0.75) 0%, transparent 60%);
    opacity: 0;
    transition: opacity 0.35s ease;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    padding-bottom: 18px;
}

.gallery-card:hover .gallery-card-img .overlay {
    opacity: 1;
}

.overlay-icon {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: var(--coral);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
    transform: translateY(10px);
    transition: transform 0.3s ease 0.05s;
}

.gallery-card:hover .overlay-icon {
    transform: translateY(0);
}

/* Card number badge */
.card-number {
    position: absolute;
    top: 12px;
    left: 12px;
    background: var(--maroon);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 20px;
    letter-spacing: 1px;
    z-index: 2;
}

.gallery-card-body {
    padding: 16px 18px 18px;
}

.gallery-card-body h4 {
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    font-weight: 600;
    color: var(--navy);
    margin: 0 0 8px;
    line-height: 1.4;
    border: none !important;
    padding: 0 !important;
    text-transform: none !important;
}

.gallery-card-body .view-link {
    font-size: 12px;
    color: var(--coral);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: gap 0.2s;
}

.gallery-card:hover .view-link {
    gap: 9px;
}

/* ===== EMPTY STATE ===== */
.gallery-empty {
    text-align: center;
    padding: 80px 20px;
    grid-column: 1 / -1;
}

.gallery-empty i {
    font-size: 48px;
    color: #ccc;
    display: block;
    margin-bottom: 15px;
}

.gallery-empty p {
    color: #999;
    font-size: 16px;
}

/* ===== PAGINATION ===== */
.pagination-wrap {
    display: flex;
    justify-content: center;
    margin-top: 50px;
    gap: 8px;
    flex-wrap: wrap;
    padding: 0 20px;
}

.pagination-wrap a,
.pagination-wrap span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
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
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border-color: #e8e8e8;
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

.pagination-wrap a.prev-next {
    width: auto;
    padding: 0 16px;
    font-size: 13px;
    letter-spacing: 0.5px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1100px) {
    .gallery-grid { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 768px) {
    .gallery-grid { grid-template-columns: repeat(2, 1fr); padding: 0 20px; gap: 16px; }
    .gallery-hero h1 { font-size: 36px; }
}

@media (max-width: 480px) {
    .gallery-grid { grid-template-columns: 1fr; }
}
</style>

<div class="gallery-page">

    <!-- HERO -->
    <div class="gallery-hero">
        <h1>Our <span>Gallery</span></h1>
        <p>Moments & Memories from GICGW</p>
        <div class="hero-line"></div>
    </div>

    <?php
    include "config.php";

    $limit  = 12;
    $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    $sql    = "SELECT * FROM gallery WHERE status = 1 ORDER BY id DESC LIMIT {$offset}, {$limit}";
    $result = mysqli_query($conn, $sql) or die("Query Failed.");
    ?>

    <div class="gallery-grid">
        <?php
        if (mysqli_num_rows($result) > 0):
            $counter = $offset + 1;
            while ($row = mysqli_fetch_assoc($result)):
                $title = htmlspecialchars($row['bio']);
                $id    = (int)$row['id'];
                $img   = 'admin/upload/' . htmlspecialchars($row['Cover_photo']);
        ?>
        <a class="gallery-card" href="single_gallery.php?id=<?php echo $id; ?>">
            <div class="gallery-card-img">
                <span class="card-number"><?php echo str_pad($counter, 2, '0', STR_PAD_LEFT); ?></span>
                <img src="<?php echo $img; ?>" alt="<?php echo $title; ?>" onerror="this.src='image/slider2.jpg'">
                <div class="overlay">
                    <div class="overlay-icon">&#8594;</div>
                </div>
            </div>
            <div class="gallery-card-body">
                <h4><?php echo $title; ?></h4>
                <span class="view-link">View Album &#8594;</span>
            </div>
        </a>
        <?php
            $counter++;
            endwhile;
        else:
        ?>
        <div class="gallery-empty">
            <i class="fas fa-images"></i>
            <p>No gallery items found.</p>
        </div>
        <?php endif; ?>
    </div>

    <?php
    // Pagination
    $sql1   = "SELECT COUNT(*) AS total FROM gallery WHERE status = 1";
    $result1= mysqli_query($conn, $sql1);
    $row1   = mysqli_fetch_assoc($result1);
    $total  = $row1['total'];
    $total_page = ceil($total / $limit);

    if ($total_page > 1):
    ?>
    <div class="pagination-wrap">
        <?php if ($page > 1): ?>
            <a class="prev-next" href="gallery.php?page=<?php echo $page-1; ?>">&#8592; Prev</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_page; $i++): ?>
            <?php if ($i == $page): ?>
                <span class="active-pg"><?php echo $i; ?></span>
            <?php else: ?>
                <a href="gallery.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $total_page): ?>
            <a class="prev-next" href="gallery.php?page=<?php echo $page+1; ?>">Next &#8594;</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div>

<?php include 'main_footer.php'; ?>