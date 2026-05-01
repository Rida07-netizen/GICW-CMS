<?php
include 'config.php';

// Get post ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id     = (int) $_GET['id'];
$sql    = "SELECT * FROM post WHERE post_id = $id AND status = 1";
$result = mysqli_query($conn, $sql) or die("Query Failed.");

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit;
}

$row  = mysqli_fetch_assoc($result);
$date = date('d M Y', strtotime($row['post_date']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['title']); ?> | GICW Faisalabad</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6fb;
            color: #333;
        }

        /* ── Header ── */
        .top-header-bg {
            background: #3d1a1a;
            padding: 20px 0;
            color: #fff;
            border-bottom: 3px solid #2e1212;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-left img { width: 100px; }

        .college-name h1 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            line-height: 1.2;
        }

        .college-name p {
            margin: 5px 0 0;
            font-size: 16px;
            color: #ff7261;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* ── Breadcrumb ── */
        .breadcrumb-bar {
            background: #3d1a1a;
            padding: 10px 40px;
        }

        .breadcrumb-bar a, .breadcrumb-bar span {
            color: #ffcccc;
            font-size: 13px;
            text-decoration: none;
        }

        .breadcrumb-bar a:hover { color: #ff7261; }
        .breadcrumb-bar .separator { margin: 0 8px; color: #ff7261; }

        /* ── Post Detail Card ── */
        .post-wrapper {
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .post-hero {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
        }

        .post-body {
            padding: 40px;
        }

        .post-category {
            display: inline-block;
            background: #ff7261;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 14px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
        }

        .post-title {
            font-size: 30px;
            font-weight: 700;
            color: #02113b;
            line-height: 1.3;
            margin-bottom: 14px;
        }

        .post-meta {
            display: flex;
            gap: 24px;
            font-size: 13px;
            color: #888;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .post-meta i { margin-right: 5px; color: #d35612; }

        .post-divider {
            border: none;
            border-top: 2px solid #f0f0f0;
            margin-bottom: 30px;
        }

        .post-content {
            font-size: 16px;
            line-height: 1.9;
            color: #555;
            text-align: justify;
        }

        /* ── Back Button ── */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 auto 40px;
            background: #3d1a1a;
            color: #fff;
            padding: 10px 24px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .back-btn:hover {
            background: #d35612;
            color: #fff;
            text-decoration: none;
        }

        .back-btn-wrap {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 15px 40px;
        }

        /* ── Related Posts ── */
        .related-section {
            max-width: 900px;
            margin: 0 auto 60px;
            padding: 0 15px;
        }

        .related-section h3 {
            border-left: 6px solid #d35612;
            padding-left: 15px;
            color: #02113b;
            font-size: 20px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .related-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.07);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }

        .related-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.12);
        }

        .related-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .related-card .rc-body { padding: 15px; }

        .related-card .rc-body h5 {
            font-size: 15px;
            font-weight: 600;
            color: #02113b;
            margin-bottom: 6px;
        }

        .related-card .rc-body span {
            font-size: 12px;
            color: #999;
        }

        .related-card .rc-body a {
            display: block;
            margin-top: 10px;
            color: #d35612;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
        }

        .related-card .rc-body a:hover { color: #3d1a1a; }

        @media (max-width: 768px) {
            .post-body { padding: 24px; }
            .post-title { font-size: 22px; }
        }
    </style>
</head>
<body>

<?php include 'main_header.php'; ?>

<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <a href="index.php">Home</a>
    <span class="separator">›</span>
    <a href="index.php">Events</a>
    <span class="separator">›</span>
    <span style="color:#fff;"><?php echo htmlspecialchars($row['title']); ?></span>
</div>

<!-- Post Detail -->
<div class="post-wrapper">

    <?php if (!empty($row['post_img'])): ?>
        <img class="post-hero"
             src="admin/upload/<?php echo htmlspecialchars($row['post_img']); ?>"
             alt="<?php echo htmlspecialchars($row['title']); ?>"
             onerror="this.style.display='none'">
    <?php endif; ?>

    <div class="post-body">

        <?php if (!empty($row['category'])): ?>
            <span class="post-category"><?php echo htmlspecialchars($row['category']); ?></span>
        <?php endif; ?>

        <h1 class="post-title"><?php echo htmlspecialchars($row['title']); ?></h1>

        <div class="post-meta">
            <span><i class="fa fa-calendar"></i><?php echo $date; ?></span>
            <?php if (!empty($row['category'])): ?>
                <span><i class="fa fa-tag"></i><?php echo htmlspecialchars($row['category']); ?></span>
            <?php endif; ?>
        </div>

        <hr class="post-divider">

        <div class="post-content">
            <?php echo nl2br(htmlspecialchars($row['description'])); ?>
        </div>

    </div>
</div>

<!-- Back Button -->
<div class="back-btn-wrap">
    <a href="javascript:history.back()" class="back-btn">
        <i class="fa fa-arrow-left"></i> Go Back
    </a>
</div>

<!-- Related Posts (same category) -->
<?php
$category    = mysqli_real_escape_string($conn, $row['category']);
$rel_sql     = "SELECT post_id, title, post_date, post_img 
                FROM post 
                WHERE status = 1 AND category = '$category' AND post_id != $id 
                ORDER BY post_id DESC LIMIT 3";
$rel_result  = mysqli_query($conn, $rel_sql);

if ($rel_result && mysqli_num_rows($rel_result) > 0):
?>
<div class="related-section">
    <h3>Related Posts</h3>
    <div class="row">
    <?php while ($rel = mysqli_fetch_assoc($rel_result)):
        $rel_date = date('d M Y', strtotime($rel['post_date']));
        $rel_img  = !empty($rel['post_img'])
                    ? 'admin/upload/' . htmlspecialchars($rel['post_img'])
                    : 'image/slider2.jpg';
    ?>
        <div class="col-md-4 mb-4">
            <div class="related-card">
                <img src="<?php echo $rel_img; ?>"
                     alt="<?php echo htmlspecialchars($rel['title']); ?>"
                     onerror="this.src='image/slider2.jpg'">
                <div class="rc-body">
                    <h5><?php echo htmlspecialchars($rel['title']); ?></h5>
                    <span><i class="fa fa-calendar"></i> <?php echo $rel_date; ?></span>
                    <a href="post-detail.php?id=<?php echo $rel['post_id']; ?>">Read More →</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
</div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'main_footer.php'; ?>

</body>
</html>