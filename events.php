<?php
require_once 'config.php';  // your existing $conn

$cat  = isset($_GET['cat'])  ? mysqli_real_escape_string($conn, $_GET['cat'])  : '';
$year = isset($_GET['year']) ? (int)$_GET['year'] : 0;

$where = [];
if ($cat && in_array($cat, ['sports','academic','meeting','community'])) {
    $where[] = "category = '$cat'";
}
if ($year > 0) {
    $where[] = "YEAR(event_date) = $year";
}
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$events      = mysqli_query($conn, "SELECT * FROM events $whereSQL ORDER BY event_date DESC");
$total       = mysqli_num_rows($events);
$yearsResult = mysqli_query($conn, "SELECT DISTINCT YEAR(event_date) AS yr FROM events ORDER BY yr DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Events</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; color: #222; }
  .hero { background: #0f1d3a; color: white; padding: 3rem 2rem 2rem; position: relative; overflow: hidden; }
  .hero::after { content: ''; position: absolute; top: -40px; right: -40px; width: 200px; height: 200px; border-radius: 50%; border: 2px solid rgba(211,84,30,0.2); }
  .hero-label { display: flex; align-items: center; gap: 10px; margin-bottom: 1rem; }
  .hero-accent { width: 4px; height: 28px; background: #d3541e; border-radius: 2px; }
  .hero-section { font-size: 12px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.5); }
  .hero h1 { font-size: 2rem; font-weight: 700; }
  .hero p  { font-size: 14px; color: rgba(255,255,255,0.5); margin-top: 6px; }
  .filters { background: white; padding: 0.9rem 2rem; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; border-bottom: 1px solid #e2e5ea; position: sticky; top: 0; z-index: 100; }
  .filter-btn { font-size: 13px; padding: 6px 16px; border-radius: 20px; border: 1.5px solid #dde1e8; background: transparent; cursor: pointer; color: #555; font-weight: 500; text-decoration: none; transition: all 0.15s; }
  .filter-btn:hover, .filter-btn.active { background: #d3541e; border-color: #d3541e; color: white; }
  .year-select { font-size: 13px; padding: 6px 14px; border-radius: 8px; border: 1.5px solid #dde1e8; background: white; cursor: pointer; color: #555; margin-left: auto; }
  .container { max-width: 1100px; margin: 0 auto; padding: 2rem; }
  .count-text { font-size: 13px; color: #888; margin-bottom: 1.5rem; }
  .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; }
  .card { background: white; border-radius: 14px; overflow: hidden; border: 1px solid #e2e5ea; transition: transform 0.2s; }
  .card:hover { transform: translateY(-4px); }
  .card img { width: 100%; height: 200px; object-fit: cover; display: block; }
  .card-img-placeholder { width: 100%; height: 200px; background: #1a2e5a; display: flex; align-items: center; justify-content: center; }
  .card-body { padding: 1.25rem; }
  .tag { display: inline-block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; padding: 3px 10px; border-radius: 20px; margin-bottom: 10px; }
  .tag-sports    { background: #fef0ea; color: #b84412; }
  .tag-academic  { background: #e8f0fe; color: #1a56c4; }
  .tag-community { background: #e6f4ea; color: #217a40; }
  .tag-meeting   { background: #faf0ff; color: #7b3db5; }
  .card-title { font-size: 16px; font-weight: 600; color: #0f1d3a; margin-bottom: 8px; line-height: 1.35; }
  .card-date { font-size: 13px; color: #888; margin-bottom: 14px; }
  .card-desc { font-size: 13px; color: #555; margin-bottom: 14px; line-height: 1.6; }
  .read-more { font-size: 13px; font-weight: 600; color: #d3541e; text-decoration: none; }
  .read-more:hover { text-decoration: underline; }
  .empty { text-align: center; padding: 4rem 2rem; color: #aaa; }
</style>
</head>
<body>

<div class="hero">
  <div class="hero-label">
    <div class="hero-accent"></div>
    <div class="hero-section">School</div>
  </div>
  <h1>Events</h1>
  <p>Stay up to date with all school activities and programs</p>
</div>

<form class="filters" method="GET" action="events.php">
  <?php
  $cats = ['all' => 'All', 'sports' => 'Sports', 'academic' => 'Academic', 'meeting' => 'Meetings', 'community' => 'Community'];
  foreach ($cats as $key => $label):
    $isActive = ($key === 'all' && !$cat) || $cat === $key ? 'active' : '';
  ?>
    <a href="events.php?cat=<?= $key === 'all' ? '' : $key ?>&year=<?= $year ?>"
       class="filter-btn <?= $isActive ?>"><?= $label ?></a>
  <?php endforeach; ?>
  <select class="year-select" name="year" onchange="this.form.submit()">
    <option value="0">All Years</option>
    <?php while ($row = mysqli_fetch_assoc($yearsResult)): ?>
      <option value="<?= $row['yr'] ?>" <?= $year === (int)$row['yr'] ? 'selected' : '' ?>>
        <?= $row['yr'] ?>
      </option>
    <?php endwhile; ?>
  </select>
</form>

<div class="container">
  <div class="count-text">Showing <?= $total ?> event<?= $total !== 1 ? 's' : '' ?></div>

  <?php if ($total === 0): ?>
    <div class="empty"><h3>No events found</h3><p>Try a different filter.</p></div>
  <?php else: ?>
  <div class="grid">
    <?php while ($event = mysqli_fetch_assoc($events)): ?>
    <div class="card">
      <?php if ($event['image'] && file_exists('uploads/events/' . $event['image'])): ?>
        <img src="uploads/events/<?= htmlspecialchars($event['image']) ?>" alt="<?= htmlspecialchars($event['title']) ?>">
      <?php else: ?>
        <div class="card-img-placeholder">
          <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
            <rect x="5" y="10" width="50" height="40" rx="4" stroke="white" stroke-width="2"/>
            <circle cx="22" cy="28" r="7" stroke="white" stroke-width="2"/>
            <path d="M5 45l13-13 10 10 8-8 19 11" stroke="white" stroke-width="2" stroke-linejoin="round"/>
          </svg>
        </div>
      <?php endif; ?>
      <div class="card-body">
        <span class="tag tag-<?= $event['category'] ?>"><?= ucfirst($event['category']) ?></span>
        <div class="card-title"><?= htmlspecialchars($event['title']) ?></div>
        <div class="card-date"><?= date('d M Y', strtotime($event['event_date'])) ?></div>
        <?php if ($event['description']): ?>
          <div class="card-desc"><?= htmlspecialchars(substr($event['description'], 0, 100)) ?>...</div>
        <?php endif; ?>
        <a href="event_detail.php?id=<?= $event['id'] ?>" class="read-more">Read More →</a>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>
</div>

</body>
</html>