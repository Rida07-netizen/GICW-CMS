<?php
require_once '../config.php';  // go up one level from admin/ to find config.php

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ADD EVENT
    if ($action === 'add') {
        $title       = mysqli_real_escape_string($conn, trim($_POST['title']));
        $description = mysqli_real_escape_string($conn, trim($_POST['description']));
        $category    = mysqli_real_escape_string($conn, $_POST['category']);
        $event_date  = mysqli_real_escape_string($conn, $_POST['event_date']);
        $image       = '';

        if (!empty($_FILES['image']['name'])) {
            $ext      = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $filename = uniqid('event_') . '.' . $ext;
            if (in_array($ext, ['jpg','jpeg','png','webp','gif'])) {
                // Save directly in GICW-CMS root (one level up from admin/)
                move_uploaded_file($_FILES['image']['tmp_name'], '../' . $filename);
                $image = $filename;
            }
        }

        mysqli_query($conn, "INSERT INTO events (title, description, category, event_date, image)
                             VALUES ('$title','$description','$category','$event_date','$image')");
        $msg = 'success:Event added successfully!';
    }

    // DELETE EVENT
    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        // Also delete the image file from root
        $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM events WHERE id = $id"));
        if ($row && $row['image'] && file_exists('../' . $row['image'])) {
            unlink('../' . $row['image']);
        }
        mysqli_query($conn, "DELETE FROM events WHERE id = $id");
        $msg = 'success:Event deleted.';
    }
}

$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — Manage Events</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; }
  .topbar { background: #0f1d3a; padding: 1rem 2rem; display: flex; align-items: center; justify-content: space-between; }
  .topbar h1 { color: white; font-size: 16px; font-weight: 600; }
  .topbar a { color: #d3541e; font-size: 13px; text-decoration: none; }
  .container { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem 4rem; display: grid; grid-template-columns: 380px 1fr; gap: 2rem; }
  @media (max-width: 800px) { .container { grid-template-columns: 1fr; } }
  .form-card { background: white; border-radius: 14px; padding: 1.75rem; border: 1px solid #e2e5ea; }
  .form-card h2 { font-size: 15px; font-weight: 600; color: #0f1d3a; margin-bottom: 1.25rem; padding-bottom: 0.75rem; border-bottom: 1px solid #eee; }
  label { display: block; font-size: 12px; font-weight: 600; color: #555; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.05em; }
  input[type=text], input[type=date], textarea, select { width: 100%; padding: 9px 12px; border: 1.5px solid #dde1e8; border-radius: 8px; font-size: 14px; color: #222; background: #fafafa; margin-bottom: 14px; font-family: inherit; }
  input:focus, textarea:focus, select:focus { outline: none; border-color: #d3541e; }
  textarea { resize: vertical; min-height: 90px; }
  .btn-submit { width: 100%; padding: 10px; background: #d3541e; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
  .btn-submit:hover { background: #b84412; }
  .alert { padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 1rem; background: #e6f4ea; color: #217a40; }
  .table-card { background: white; border-radius: 14px; border: 1px solid #e2e5ea; overflow: hidden; }
  .table-card h2 { font-size: 15px; font-weight: 600; color: #0f1d3a; padding: 1.25rem 1.5rem; border-bottom: 1px solid #eee; }
  table { width: 100%; border-collapse: collapse; font-size: 13px; }
  th { background: #f8f9fb; padding: 10px 14px; text-align: left; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #777; border-bottom: 1px solid #eee; }
  td { padding: 12px 14px; border-bottom: 1px solid #f2f2f2; vertical-align: middle; color: #333; }
  tr:last-child td { border-bottom: none; }
  .tag { display: inline-block; font-size: 10px; font-weight: 700; text-transform: uppercase; padding: 2px 8px; border-radius: 20px; }
  .tag-sports    { background: #fef0ea; color: #b84412; }
  .tag-academic  { background: #e8f0fe; color: #1a56c4; }
  .tag-community { background: #e6f4ea; color: #217a40; }
  .tag-meeting   { background: #faf0ff; color: #7b3db5; }
  .thumb { width: 48px; height: 38px; object-fit: cover; border-radius: 6px; }
  .no-img { width: 48px; height: 38px; background: #1a2e5a; border-radius: 6px; display: flex; align-items: center; justify-content: center; }
  .btn-delete { padding: 5px 12px; background: #fee; color: #c0392b; border: 1px solid #f5c6c6; border-radius: 6px; font-size: 12px; cursor: pointer; }
  .btn-delete:hover { background: #c0392b; color: white; }
</style>
</head>
<body>

<div class="topbar">
  <h1>Admin — Manage Events</h1>
  <a href="../events.php" target="_blank">View Public Page →</a>
</div>

<div class="container">

  <!-- Add Event Form -->
  <div class="form-card">
    <h2>Add New Event</h2>

    <?php if ($msg): list($type, $text) = explode(':', $msg, 2); ?>
      <div class="alert"><?= htmlspecialchars($text) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="add">

      <label>Event Title *</label>
      <input type="text" name="title" required placeholder="e.g. Handball Championship">

      <label>Description</label>
      <textarea name="description" placeholder="Describe the event..."></textarea>

      <label>Category *</label>
      <select name="category" required>
        <option value="">-- Select Category --</option>
        <option value="sports">Sports</option>
        <option value="academic">Academic</option>
        <option value="meeting">Meeting</option>
        <option value="community">Community</option>
      </select>

      <label>Event Date *</label>
      <input type="date" name="event_date" required>

      <label>Image (optional)</label>
      <input type="file" name="image" accept="image/*" style="margin-bottom:14px;">

      <button type="submit" class="btn-submit">+ Add Event</button>
    </form>
  </div>

  <!-- Events Table -->
  <div class="table-card">
    <h2>All Events (<?= mysqli_num_rows($events) ?>)</h2>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Image</th>
          <th>Title</th>
          <th>Category</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($events) === 0): ?>
          <tr><td colspan="6" style="text-align:center;color:#aaa;padding:2rem;">No events yet. Add one!</td></tr>
        <?php else: ?>
          <?php while ($e = mysqli_fetch_assoc($events)): ?>
          <tr>
            <td><?= $e['id'] ?></td>
            <td>
              <?php if ($e['image'] && file_exists('../' . $e['image'])): ?>
                <img class="thumb" src="../<?= htmlspecialchars($e['image']) ?>" alt="">
              <?php else: ?>
                <div class="no-img">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="5" width="18" height="14" rx="2" stroke="rgba(255,255,255,0.4)" stroke-width="1.5"/>
                    <circle cx="9" cy="10" r="2" stroke="rgba(255,255,255,0.4)" stroke-width="1.5"/>
                    <path d="M3 18l5-5 4 4 3-3 6 4" stroke="rgba(255,255,255,0.4)" stroke-width="1.5" stroke-linejoin="round"/>
                  </svg>
                </div>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($e['title']) ?></td>
            <td><span class="tag tag-<?= $e['category'] ?>"><?= ucfirst($e['category']) ?></span></td>
            <td><?= date('d M Y', strtotime($e['event_date'])) ?></td>
            <td>
              <form method="POST" onsubmit="return confirm('Delete this event?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $e['id'] ?>">
                <button class="btn-delete">Delete</button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>
</body>
</html>