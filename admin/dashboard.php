<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Admin Dashboard — GICW</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:   #02113b;
            --coral:  #ff7261;
            --cream:  #fdf6f0;
            --light:  #f4f6fb;
            --card-bg:#ffffff;
            --text:   #1a1a2e;
            --muted:  #8a90a8;
        }

        body {
            background: var(--light);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--navy);
            display: flex;
            flex-direction: column;
            padding: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            overflow: hidden;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            bottom: -80px; right: -60px;
            width: 260px; height: 260px;
            border-radius: 50%;
            background: rgba(255,114,97,0.08);
            pointer-events: none;
        }

        .sidebar-brand {
            padding: 32px 28px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .sidebar-brand .logo-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px; height: 42px;
            background: var(--coral);
            border-radius: 12px;
            margin-bottom: 14px;
        }

        .sidebar-brand .logo-badge i {
            color: #fff;
            font-size: 18px;
        }

        .sidebar-brand h2 {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .sidebar-brand p {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            color: rgba(255,255,255,0.25);
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 8px 12px 6px;
            margin-top: 8px;
        }

        .nav-link-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s, color 0.2s;
        }

        .nav-link-item i {
            width: 18px;
            text-align: center;
            font-size: 14px;
        }

        .nav-link-item:hover,
        .nav-link-item.active {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }

        .nav-link-item.active {
            background: rgba(255,114,97,0.18);
            color: var(--coral);
        }

        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid rgba(255,255,255,0.07);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            background: rgba(255,114,97,0.12);
            color: var(--coral);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid rgba(255,114,97,0.2);
            transition: background 0.2s, border-color 0.2s;
        }

        .logout-btn:hover {
            background: rgba(255,114,97,0.25);
            border-color: rgba(255,114,97,0.4);
            color: var(--coral);
        }

        /* ── MAIN ── */
        .main-wrap {
            margin-left: 260px;
            flex: 1;
            padding: 40px 44px;
            min-height: 100vh;
        }

        /* ── TOP BAR ── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 38px;
        }

        .topbar-left h1 {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.5px;
        }

        .topbar-left p {
            font-size: 13px;
            color: var(--muted);
            margin-top: 4px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            border: 1px solid #e8e8ee;
            border-radius: 40px;
            padding: 6px 16px 6px 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .user-pill .avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--navy);
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
        }

        .user-pill span {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .user-pill .role-badge {
            font-size: 10px;
            font-weight: 700;
            background: rgba(255,114,97,0.12);
            color: var(--coral);
            border-radius: 20px;
            padding: 2px 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .topbar-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 10px;
            background: rgba(239,68,68,0.08);
            color: #ef4444;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid rgba(239,68,68,0.2);
            transition: background 0.2s, border-color 0.2s;
        }

        .topbar-logout:hover {
            background: rgba(239,68,68,0.16);
            border-color: rgba(239,68,68,0.35);
            color: #ef4444;
        }

        /* ── MODULE CARDS ── */
        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 18px;
            letter-spacing: -0.3px;
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .module-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 28px 20px 22px;
            text-align: center;
            text-decoration: none;
            border: 1px solid rgba(2,17,59,0.06);
            box-shadow: 0 2px 12px rgba(2,17,59,0.06);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            position: relative;
            overflow: hidden;
        }

        .module-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--m-color, var(--coral));
            transform: scaleX(0);
            transition: transform 0.3s ease;
            transform-origin: left;
        }

        .module-card:hover::before { transform: scaleX(1); }

        .module-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(2,17,59,0.12);
            border-color: rgba(2,17,59,0.1);
        }

        .module-icon {
            width: 56px; height: 56px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            background: var(--m-bg, rgba(255,114,97,0.1));
            color: var(--m-color, var(--coral));
            transition: transform 0.3s;
        }

        .module-card:hover .module-icon { transform: scale(1.1) rotate(-4deg); }

        .module-card span {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.2px;
        }

        /* Color variants */
        .m-blue  { --m-color: #007bff; --m-bg: rgba(0,123,255,0.1); }
        .m-coral { --m-color: #ff7261; --m-bg: rgba(255,114,97,0.1); }
        .m-green { --m-color: #10b981; --m-bg: rgba(16,185,129,0.1); }
        .m-purple{ --m-color: #8b5cf6; --m-bg: rgba(139,92,246,0.1); }
        .m-orange{ --m-color: #f59e0b; --m-bg: rgba(245,158,11,0.1); }
        .m-navy  { --m-color: #02113b; --m-bg: rgba(2,17,59,0.08); }

        @media(max-width:1100px) {
            .modules-grid { grid-template-columns: repeat(3,1fr); }
            .stats-row { grid-template-columns: repeat(2,1fr); }
        }

        @media(max-width:768px) {
            .sidebar { width: 0; overflow: hidden; }
            .main-wrap { margin-left: 0; padding: 24px 20px; }
            .modules-grid { grid-template-columns: repeat(2,1fr); }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="images/logo.png" alt="Logo" style="width:42px; height:42px; border-radius:12px; object-fit:contain; margin-bottom:14px; display:block;">
        <h2>GICGW Admin</h2>
        <p>Control Panel</p>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Main</div>
        <a href="dashboard.php" class="nav-link-item active">
            <i class="fas fa-gauge-high"></i> Dashboard
        </a>

        <div class="nav-label">Content</div>
        <a href="category.php" class="nav-link-item">
            <i class="fas fa-list"></i> Categories
        </a>
        <a href="post.php" class="nav-link-item">
            <i class="fas fa-newspaper"></i> Posts
        </a>
        <a href="gallery.php" class="nav-link-item">
            <i class="fas fa-images"></i> Gallery
        </a>

        <div class="nav-label">Settings</div>
        <a href="users.php" class="nav-link-item">
            <i class="fas fa-users"></i> Users
        </a>
        <a href="settings.php" class="nav-link-item">
            <i class="fas fa-gear"></i> Settings
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Sign Out
        </a>
    </div>
</aside>

<!-- MAIN -->
<div class="main-wrap">

    <!-- TOP BAR -->
    <div class="topbar">
        <div class="topbar-left">
            <h1>Dashboard</h1>
            <p>Good day — here's what's happening.</p>
        </div>
        <div class="topbar-right">
            <div class="user-pill">
                <div class="avatar"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></div>
                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <span class="role-badge">
                    <?php echo $_SESSION['user_role'] == 1 ? 'Super Admin' : 'Admin'; ?>
                </span>
            </div>
            <a href="logout.php" class="topbar-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- MODULE CARDS -->
    <div class="section-title">Quick Access</div>
    <div class="modules-grid">
        <a href="category.php" class="module-card m-blue">
            <div class="module-icon"><i class="fas fa-list"></i></div>
            <span>Manage Categories</span>
        </a>
        <a href="post.php" class="module-card m-coral">
            <div class="module-icon"><i class="fas fa-newspaper"></i></div>
            <span>Manage Posts</span>
        </a>
        <a href="gallery.php" class="module-card m-green">
            <div class="module-icon"><i class="fas fa-images"></i></div>
            <span>Gallery</span>
        </a>
        <a href="users.php" class="module-card m-purple">
            <div class="module-icon"><i class="fas fa-users"></i></div>
            <span>Users</span>
        </a>
        <a href="settings.php" class="module-card m-navy">
            <div class="module-icon"><i class="fas fa-gear"></i></div>
            <span>Settings</span>
        </a>
    </div>


</div>

</body>
</html>