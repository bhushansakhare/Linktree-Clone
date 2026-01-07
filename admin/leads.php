<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

/* ===== Pagination ===== */
$leadsPerPage = 5; // now 5 leads per page
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $leadsPerPage;

/* ===== COUNT TOTAL LEADS ===== */
$countQuery = "SELECT COUNT(*) AS total FROM leads";
$countRes = mysqli_query($conn, $countQuery);
$totalLeads = mysqli_fetch_assoc($countRes)['total'];
$totalPages = ceil($totalLeads / $leadsPerPage);

/* ===== GET LEADS WITH USER ===== */
$query = "
    SELECT
        leads.*,
        users.username
    FROM leads
    LEFT JOIN users ON users.id = leads.user_id
    ORDER BY leads.created_at DESC
    LIMIT $offset, $leadsPerPage
";
$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Leads</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <style>
        .card{
            background:#fff;
            padding:20px;
            border-radius:14px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }
        table{
            width:100%;
            border-collapse:collapse;
        }
        th,td{
            padding:12px 14px;
            border-bottom:1px solid #eee;
            text-align:left;
            font-size:14px;
        }
        th{background:#f8fafc}
        .badge{
            padding:4px 10px;
            border-radius:20px;
            font-size:12px;
            font-weight:600;
        }
        .spam{background:#fee2e2;color:#b91c1c}
        .valid{background:#dcfce7;color:#15803d}
        .btn{
            padding:6px 12px;
            border-radius:8px;
            font-size:12px;
            border:none;
            cursor:pointer;
            text-decoration:none;
        }
        .btn-spam{background:#ef4444;color:#fff}
        .btn-valid{background:#22c55e;color:#fff}

        /* Pagination */
        .pagination{
            margin-top:20px;
            display:flex;
            justify-content:center;
            gap:8px;
            flex-wrap:wrap;
        }
        .pagination a{
            padding:6px 12px;
            background:#f1f5f9;
            color:#334155;
            border-radius:6px;
            text-decoration:none;
        }
        .pagination a.active{
            background:#22c55e;
            color:#fff;
        }
        .pagination a:hover:not(.active){
            background:#e2e8f0;
        }
    </style>
</head>
<body>

<div class="dashboard">
    <?php include "sidebar.php"; ?>

    <div class="main-content">
        <?php include "header.php"; ?>

        <div class="card">
            <h2>📋 User Leads</h2>
            <br>

            <table>
                <tr>
                    <th>User</th>
                    <th>Lead Info</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php while($row = mysqli_fetch_assoc($result)){ ?>
                <tr>
                    <td><?= htmlspecialchars($row['username']) ?></td>

                    <td>
                        <strong><?= htmlspecialchars($row['name']) ?></strong><br>
                        <?= htmlspecialchars($row['email']) ?><br>
                        <?= htmlspecialchars($row['phone']) ?>
                    </td>

                    <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>

                    <td><?= date("d M Y h:i A", strtotime($row['created_at'])) ?></td>

                    <td>
                        <?php if($row['is_spam']){ ?>
                            <span class="badge spam">Spam</span>
                        <?php }else{ ?>
                            <span class="badge valid">Valid</span>
                        <?php } ?>
                    </td>

                    <td>
                        <?php if(!$row['is_spam']){ ?>
                            <a href="mark_spam.php?id=<?= $row['id'] ?>" class="btn btn-spam">Mark Spam</a>
                        <?php }else{ ?>
                            <a href="mark_valid.php?id=<?= $row['id'] ?>" class="btn btn-valid">Mark Valid</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </table>

            <!-- PAGINATION -->
            <?php if($totalPages>1){ ?>
            <div class="pagination">
                <?php for($i=1;$i<=$totalPages;$i++){ ?>
                    <a href="?page=<?= $i ?>" class="<?php if($i==$page) echo 'active'; ?>"><?= $i ?></a>
                <?php } ?>
            </div>
            <?php } ?>

        </div>
    </div>
</div>

</body>
</html>
