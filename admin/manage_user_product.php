<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

/* ===== PAGINATION SETTINGS ===== */
$limit = 5; // 5 promotions per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

/* ===== COUNT TOTAL PROMOTIONS ===== */
$countRes = mysqli_query($conn, "SELECT COUNT(*) as total FROM user_promotions");
$countRow = mysqli_fetch_assoc($countRes);
$totalRows = $countRow['total'];
$totalPages = ceil($totalRows / $limit);

/* ===== FETCH PAGINATED PROMOTIONS ===== */
$res = mysqli_query($conn, "
    SELECT up.*, u.username
    FROM user_promotions up
    JOIN users u ON u.id = up.user_id
    ORDER BY up.created_at DESC
    LIMIT $offset, $limit
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage User Products</title>

    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/manage_links.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: "Inter", system-ui, sans-serif;
            background: #f8fafc;
        }

        main h1 {
            margin-bottom: 20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:#fff;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 10px 20px rgba(0,0,0,0.08);
        }
        th,td{
            padding:12px;
            border-bottom:1px solid #e5e7eb;
            text-align:left;
            font-size:14px;
        }
        th{
            background:#0f172a;
            color:#fff;
        }
        img{
            width:60px;
            height:60px;
            object-fit:cover;
            border-radius:8px;
        }
        .badge{
            padding:4px 10px;
            border-radius:20px;
            font-size:12px;
            color:#fff;
            font-weight:600;
        }
        .active{ background:#22c55e; }
        .inactive{ background:#ef4444; }
        .type{ background:#3b82f6; }

        /* ===== PAGINATION ===== */
        .pagination{
            display:flex;
            flex-wrap:wrap;
            justify-content:center;
            gap:8px;
            margin:20px 0;
        }

        .page-btn{
            padding:8px 14px;
            border-radius:8px;
            background:#0f172a;
            color:#fff;
            text-decoration:none;
            font-weight:600;
            transition: all 0.25s ease;
        }

        .page-btn:hover{
            background:#1e40af;
            transform: translateY(-2px);
            box-shadow:0 4px 12px rgba(0,0,0,0.2);
        }

        .page-btn.active{
            background:#2563eb;
            box-shadow:0 6px 15px rgba(37,99,235,0.35);
        }

        /* ===== RESPONSIVE TABLE ===== */
        @media(max-width:768px){
            table, thead, tbody, th, td, tr {
                display:block;
            }

            thead tr{
                display:none;
            }

            tr{
                margin-bottom:15px;
                background:#fff;
                border-radius:10px;
                padding:10px;
                box-shadow:0 4px 12px rgba(0,0,0,0.05);
            }

            td{
                padding:10px;
                text-align:right;
                position:relative;
            }

            td::before{
                content: attr(data-label);
                position:absolute;
                left:10px;
                width:50%;
                padding-left:5px;
                font-weight:600;
                text-align:left;
            }

            img{
                width:50px;
                height:50px;
            }
        }

        @media(max-width:480px){
            .page-btn{
                padding:6px 10px;
                font-size:13px;
            }

            td::before{
                font-size:13px;
            }
        }
    </style>
</head>
<body>

<div class="dashboard">
    <?php include "sidebar.php"; ?>

    <div class="main-content">
        <?php include "header.php"; ?>

        <main>
            <h1>Manage User Products</h1>

            <table>
                <tr>
                    <th>User</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Action Link</th>
                    <th>Status</th>
                    <th>Clicks</th>
                    <th>Date</th>
                </tr>

                <?php if(mysqli_num_rows($res)>0){
                    while($p=mysqli_fetch_assoc($res)){
                ?>
                <tr>
                    <td data-label="User">@<?php echo htmlspecialchars($p['username']); ?></td>
                    <td data-label="Image">
                        <?php if(!empty($p['image'])){ ?>
                            <img src="../uploads/promotions/<?php echo $p['image']; ?>">
                        <?php } ?>
                    </td>
                    <td data-label="Title"><?php echo htmlspecialchars($p['title']); ?></td>
                    <td data-label="Type">
                        <span class="badge type"><?php echo ucfirst($p['type']); ?></span>
                    </td>
                    <td data-label="Action Link">
                        <?php if(!empty($p['action_link'])){ ?>
                            <a href="<?php echo htmlspecialchars($p['action_link']); ?>" target="_blank">Open</a>
                        <?php } ?>
                    </td>
                    <td data-label="Status">
                        <span class="badge <?php echo $p['is_active']?'active':'inactive'; ?>">
                            <?php echo $p['is_active']?'Active':'Hidden'; ?>
                        </span>
                    </td>
                    <td data-label="Clicks"><?php echo (int)$p['clicks']; ?></td>
                    <td data-label="Date"><?php echo date("d M Y",strtotime($p['created_at'])); ?></td>
                </tr>
                <?php }}else{ ?>
                <tr>
                    <td colspan="8" style="text-align:center;color:#64748b">
                        No products found
                    </td>
                </tr>
                <?php } ?>
            </table>

            <!-- PAGINATION -->
            <?php if($totalPages > 1){ ?>
            <div class="pagination">
                <a href="?page=<?php echo max(1, $page-1); ?>" class="page-btn">Prev</a>

                <?php
                for($i=1; $i<=$totalPages; $i++){
                    $activeClass = ($i == $page) ? 'active' : '';
                    echo '<a href="?page='.$i.'" class="page-btn '.$activeClass.'">'.$i.'</a>';
                }
                ?>

                <a href="?page=<?php echo min($totalPages, $page+1); ?>" class="page-btn">Next</a>
            </div>
            <?php } ?>

        </main>
    </div>
</div>

</body>
</html>
