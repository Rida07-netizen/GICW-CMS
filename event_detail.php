<?php
require_once 'config.php';  // your existing $conn

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: events.php'); exit; }

$result = mysqli_query($conn, "SELECT * FROM events WHERE id = $id LIMIT 1");
if (mysqli_num_rows($result) === 0) { header('Location: events.php'); exit; }
$event = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($event['title']) ?> — Events</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; color: #222; }
  .topbar { background: #0f1d3a; padding: 1rem 2rem; display: flex; align-items: center; gap: 12px; }
  .back-link { color: rgba(255,255,255,0.6); font-size: 13px; text-decoration: none; }
  .back-link:hover { color: white; }
  .topbar-title { color: white; font-size: 14px; font-weight: 600; }
  .container { max-width: 800px; margin: 2rem auto; padding: 0 1.5rem 4rem; }
  .card { background: white; border-radius: 16px; overflow: hidden; border: 1px solid #e2e5ea; }
  .event-img { width: 100%; height: 350px; object-fit: cover; display: block; }
  .img-placeholder { width: 100%; height: 350px; background: #1a2e5a; display: flex; align-items: center; justify-content: center; }
  .body { padding: 2rem; }
  .tag { display: inline-block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; padding: 4px 12px; border-radius: 20px; margin-bottom: 14px; }
  .tag-sports    { background: #fef0ea; color: #b84412; }
  .tag-academic  { background: #e8f0fe; color: #1a56c4; }
  .tag-community { background: #e6f4ea; color: #217a40; }
  .tag-meeting   { background: #faf0ff; color: #7b3db5; }
  h1 { font-size: 1.75rem; font-weight: 700; color: #0f1d3a; margin-bottom: 10px; }
  .date { font-size: 14px; color: #888; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #eee; }
  .description { font-size: 15px; line-height: 1.8; color: #444; }
  .back-btn { display: inline-block; margin-top: 2rem; padding: 10px 24px; background: #d3541e; color: white; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; }
  .back-btn:hover { background: #b84412; }
</style>
</head>
<body>

<div class="topbar">
  <a href="events.php" class="back-link">← Back</a>
  <span style="color:rgba(255,255,255,0.3)">|</span>
  <span class="topbar-title">Event Detail</span>
</div>

<div class="container">
  <div class="card">
    <?php if ($event['image'] && file_exists('uploads/events/' . $event['image'])): ?>
      <img class="event-img" src="uploads/events/<?= htmlspecialchars($event['image']) ?>" alt="">
    <?php else: ?>
      <div class="img-placeholder">
        <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
          <rect x="8" y="14" width="64" height="52" rx="4" stroke="rgba(255,255,255,0.3)" stroke-width="2"/>
          <circle cx="28" cy="36" r="9" stroke="rgba(255,255,255,0.3)" stroke-width="2"/>
          <path d="M8 58l18-18 14 14 10-10 22 14" stroke="rgba(255,255,255,0.3)" stroke-width="2" stroke-linejoin="round"/>
        </svg>
      </div>
    <?php endif; ?>
    <div class="body">
      <span class="tag tag-<?= $event['category'] ?>"><?= ucfirst($event['category']) ?></span>
      <h1><?= htmlspecialchars($event['title']) ?></h1>
      <div class="date"><?= date('l, d F Y', strtotime($event['event_date'])) ?></div>
      <div class="description">
        <?= nl2br(htmlspecialchars($event['description'] ?? 'No description available.')) ?>
      </div>
      <a href="events.php" class="back-btn">← All Events</a>
    </div>
  </div>
</div>

</body>
</html>