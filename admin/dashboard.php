<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

/* ---- Total Users ---- */
$qUsers = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$totalUsers = $qUsers ? mysqli_fetch_assoc($qUsers)['total'] : 0;

/* ---- Active Links ---- */
$qLinks = mysqli_query($conn, "SELECT COUNT(*) AS total FROM user_links WHERE is_active = 1");
$activeLinks = $qLinks ? mysqli_fetch_assoc($qLinks)['total'] : 0;

/* ---- Total Leads ---- */
$qLeads = mysqli_query($conn, "SELECT COUNT(*) AS total_leads FROM leads");
$totalLeads = $qLeads ? (int)mysqli_fetch_assoc($qLeads)['total_leads'] : 0;

/* ---- Promotion Stats ---- */
$qPromotions = mysqli_query($conn, "
    SELECT COUNT(*) AS total_promotions,
           SUM(clicks) AS total_clicks,
           SUM(is_active) AS active_promotions
    FROM user_promotions
");
$promotionStats = $qPromotions ? mysqli_fetch_assoc($qPromotions) : [
    'total_promotions' => 0,
    'total_clicks' => 0,
    'active_promotions' => 0
];

/* ---- Recent Users ---- */
$recentUsersQuery = mysqli_query($conn,"SELECT id, username, email, status, created_at FROM users ORDER BY created_at DESC LIMIT 5");

/* ---- Recent Links ---- */
$recentLinksQuery = mysqli_query($conn,"SELECT l.title, l.is_active, l.created_at, u.username AS owner_name FROM user_links l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC LIMIT 5");

/* ---- Recent Promotions ---- */
$recentPromotionsQuery = mysqli_query($conn, "
    SELECT p.title, p.is_active, p.clicks, p.created_at, u.username AS owner_name
    FROM user_promotions p
    LEFT JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Super Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<div class="dashboard">
<?php include "sidebar.php"; ?>

<div class="main-content">
<?php include "header.php"; ?>

<main>
<h1 class="page-title">Dashboard Overview</h1>

<!-- DASHBOARD CARDS -->
<div class="dashboard-cards">

<div class="card">
<div class="card-header">
<div class="card-title">Total Users</div>
<div class="card-icon users">👥</div>
</div>
<div class="card-value"><?php echo number_format($totalUsers); ?></div>
</div>

<div class="card">
<div class="card-header">
<div class="card-title">Active Links</div>
<div class="card-icon links">🔗</div>
</div>
<div class="card-value"><?php echo number_format($activeLinks); ?></div>
</div>

<div class="card">
<div class="card-header">
<div class="card-title">Total Leads</div>
<div class="card-icon leads">📋</div>
</div>
<div class="card-value"><?php echo number_format($totalLeads); ?></div>
</div>

<!-- PROMOTION CARDS -->
<div class="card">
<div class="card-header">
<div class="card-title">Total Promotions</div>
<div class="card-icon promotions">🎁</div>
</div>
<div class="card-value"><?php echo number_format($promotionStats['total_promotions']); ?></div>
</div>

<div class="card">
<div class="card-header">
<div class="card-title">Active Promotions</div>
<div class="card-icon active-promotions">✅</div>
</div>
<div class="card-value"><?php echo number_format($promotionStats['active_promotions']); ?></div>
</div>

<div class="card">
<div class="card-header">
<div class="card-title">Total Clicks</div>
<div class="card-icon clicks">🖱️</div>
</div>
<div class="card-value"><?php echo number_format($promotionStats['total_clicks']); ?></div>
</div>

</div> <!-- end dashboard-cards -->

<!-- RECENT SECTION -->
<div class="recent-section">

<!-- RECENT USERS -->
<div class="table-container">
<h3>Recent Users</h3>
<table>
<thead>
<tr>
<th>Username</th>
<th>Email</th>
<th>Status</th>
<th>Joined</th>
</tr>
</thead>
<tbody>
<?php if($recentUsersQuery): ?>
<?php while($u = mysqli_fetch_assoc($recentUsersQuery)): ?>
<tr>
<td>@<?php echo htmlspecialchars($u['username']); ?></td>
<td><?php echo htmlspecialchars($u['email']); ?></td>
<td><?php echo $u['status'] ? 'Active' : 'Blocked'; ?></td>
<td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
</tr>
<?php endwhile; ?>
<?php endif; ?>
</tbody>
</table>
</div>

<!-- RECENT LINKS -->
<div class="table-container">
<h3>Recent Links Activity</h3>
<table>
<thead>
<tr>
<th>Title</th>
<th>Owner</th>
<th>Status</th>
<th>Created</th>
</tr>
</thead>
<tbody>
<?php if($recentLinksQuery): ?>
<?php while($l = mysqli_fetch_assoc($recentLinksQuery)): ?>
<tr>
<td><?php echo htmlspecialchars($l['title']); ?></td>
<td>@<?php echo htmlspecialchars($l['owner_name']); ?></td>
<td><?php echo $l['is_active'] ? 'Active' : 'Hidden'; ?></td>
<td><?php echo date('d M Y', strtotime($l['created_at'])); ?></td>
</tr>
<?php endwhile; ?>
<?php endif; ?>
</tbody>
</table>
</div>

<!-- RECENT PROMOTIONS -->
<div class="table-container">
<h3>Recent Promotions</h3>
<table>
<thead>
<tr>
<th>Title</th>
<th>Owner</th>
<th>Status</th>
<th>Clicks</th>
<th>Created</th>
</tr>
</thead>
<tbody>
<?php if($recentPromotionsQuery): ?>
<?php while($p = mysqli_fetch_assoc($recentPromotionsQuery)): ?>
<tr>
<td><?php echo htmlspecialchars($p['title']); ?></td>
<td>@<?php echo htmlspecialchars($p['owner_name']); ?></td>
<td><?php echo $p['is_active'] ? 'Active' : 'Hidden'; ?></td>
<td><?php echo number_format($p['clicks']); ?></td>
<td><?php echo date('d M Y', strtotime($p['created_at'])); ?></td>
</tr>
<?php endwhile; ?>
<?php endif; ?>
</tbody>
</table>
</div>

</div> <!-- end recent-section -->

</main>
</div> <!-- end main-content -->
</div> <!-- end dashboard -->

<script src="../js/dashboard.js"></script>
</body>
</html>
