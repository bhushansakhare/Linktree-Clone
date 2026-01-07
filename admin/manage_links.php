<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

/* ===== PAGINATION SETUP ===== */
$limit = 5;
$page = isset($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

/* ===== TOTAL RECORDS ===== */
$totalRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM user_links");
$totalRow = mysqli_fetch_assoc($totalRes);
$totalPages = ceil($totalRow['total'] / $limit);

/* ===== FETCH LINKS WITH USER (LIMITED) ===== */
$linksRes = mysqli_query($conn, "
    SELECT l.*, u.username
    FROM user_links l
    JOIN users u ON u.id = l.user_id
    ORDER BY l.created_at DESC
    LIMIT $limit OFFSET $offset
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Links</title>
    <link rel="stylesheet" href="../css/dashboard.css">
        <link rel="stylesheet" href="../css/manage_links.css">

    <style>
        .pagination{
            margin-top:20px;
            text-align:center;
        }
        .pagination a{
            padding:8px 12px;
            margin:0 4px;
            background:#e5e7eb;
            color:#111827;
            text-decoration:none;
            border-radius:6px;
            font-weight:600;
        }
        .pagination a.active{
            background:#2563eb;
            color:#fff;
        }
    </style>
</head>
<body>

<div class="dashboard">
    <?php include "sidebar.php"; ?>

    <div class="main-content">
        <?php include "header.php"; ?>

        <main>
            <h1>Manage User Links</h1>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Title</th>
                        <th>URL</th>
                        <th>Clicks</th>
                        <th>Last Clicked</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php if(mysqli_num_rows($linksRes) > 0): ?>
                    <?php while($l = mysqli_fetch_assoc($linksRes)): ?>
                        <tr>
                            <td>@<?php echo htmlspecialchars($l['username']); ?></td>
                            <td><?php echo htmlspecialchars($l['title']); ?></td>
                            <td>
                                <?php if($l['is_active']){ ?>
                                    <a href="<?php echo $l['url']; ?>" target="_blank">
                                        Visit
                                    </a>
                                <?php } else { ?>
                                    <span style="color:red;font-weight:600;">Disabled</span>
                                <?php } ?>
                            </td>
                            <td><?php echo $l['click_count']; ?></td>
                            <td><?php echo $l['last_clicked'] ?? 'Never'; ?></td>
                            <td>
                                <?php echo $l['is_active'] ? 'Active' : 'Hidden'; ?>
                            </td>
                            <td>
                                <button onclick="toggleLink(<?php echo $l['id']; ?>)">
                                    <?php echo $l['is_active'] ? 'Disable' : 'Enable'; ?>
                                </button>

                                <button onclick="deleteLink(<?php echo $l['id']; ?>)">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;color:#6b7280;">
                            No links found
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

            <!-- PAGINATION -->
            <?php if($totalPages > 1): ?>
            <div class="pagination">
                <?php for($i=1; $i<=$totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>"
                       class="<?php echo $page == $i ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>

        </main>
    </div>
</div>

<script src="../js/manage_links.js"></script>
</body>
</html>
