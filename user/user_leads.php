<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$user_id = $_SESSION['user_id'];

/* ===== Pagination ===== */
$leadsPerPage = 5;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $leadsPerPage;

/* ===== COUNT TOTAL LEADS ===== */
$countRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM leads WHERE user_id='$user_id'");
$totalLeads = mysqli_fetch_assoc($countRes)['total'];
$totalPages = ceil($totalLeads / $leadsPerPage);

/* ===== FETCH PAGINATED LEADS ===== */
$leadsRes = mysqli_query($conn, "
    SELECT * FROM leads
    WHERE user_id = '$user_id'
    ORDER BY created_at DESC
    LIMIT $offset, $leadsPerPage
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Leads</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root{
            --dark:#0f172a;
            --light:#f8fafc;
            --gray:#64748b;
            --accent:#22c55e;
        }
        *{margin:0;padding:0;box-sizing:border-box;font-family:Inter,Arial}
        body{background:var(--light);color:var(--dark);}

        /* HEADER (MOBILE) */
        .header{
            display:none;
            background:var(--dark);
            color:#fff;
            padding:15px 18px;
            justify-content:space-between;
            align-items:center;
        }
        .menu-btn{font-size:22px;cursor:pointer}

        /* LAYOUT */
        .wrapper{display:flex;min-height:100vh}
        .sidebar{
            width:220px;
            background:var(--dark);
            color:#fff;
            padding:25px 20px;
        }
        .sidebar h2{margin-bottom:30px;font-size:18px}
        .sidebar a{
            display:block;
            color:#cbd5f5;
            padding:12px 14px;
            border-radius:10px;
            margin-bottom:8px;
            text-decoration:none;
        }
        .sidebar a:hover{background:#1e293b;color:#fff}

        /* SIDEBAR OVERLAY */
        .overlay{
            position:fixed;
            top:0; left:0; right:0; bottom:0;
            background:rgba(0,0,0,0.4);
            display:none;
            z-index:10;
        }

        .main-content{flex:1;padding:30px}
        .container{max-width:1000px;margin:0 auto}

        /* CARD */
        .card{
            background:#fff;
            border-radius:20px;
            padding:25px 30px;
            box-shadow:0 15px 35px rgba(0,0,0,0.08);
        }

        h1{font-size:22px;margin-bottom:10px}
        p.sub{color:var(--gray);font-size:14px;margin-bottom:20px}

        /* ===== RESPONSIVE TABLE ===== */
        .table-responsive{
            width:100%;
            overflow-x:auto;
        }

        .responsive-table{
            width:100%;
            border-collapse:collapse;
        }

        .responsive-table th,
        .responsive-table td{
            padding:12px 10px;
            border-bottom:1px solid #e5e7eb;
            text-align:left;
            font-size:14px;
        }

        .responsive-table th{
            background:#f1f5f9;
            color:#334155;
            font-weight:600;
        }

        /* HOVER */
        .responsive-table tbody tr:hover{
            background:#f8fafc;
        }

        /* ===== MOBILE RESPONSIVE ===== */
        @media(max-width:768px){
            .responsive-table thead{display:none;}
            .responsive-table tr{
                display:block;
                margin-bottom:15px;
                background:#fff;
                border-radius:12px;
                box-shadow:0 6px 18px rgba(0,0,0,0.08);
                padding:12px 10px;
                word-wrap: break-word; /* fix overlapping text */
            }
            .responsive-table td{
                display:flex;
                justify-content:space-between;
                border:none;
                padding:6px 0;
                white-space:normal;
                flex-wrap:wrap;
            }
            .responsive-table td::before{
                content:attr(data-label);
                font-weight:600;
                color:#64748b;
                flex: 1 0 40%; /* label takes 40% */
            }
            .responsive-table td span{
                flex: 1 0 55%; /* value takes 55% */
                word-break: break-word;
                text-align:right;
            }

            .sidebar{position:fixed;left:-250px;top:0;height:100%;z-index:20;transition:0.3s;}
            .sidebar.active{left:0;}
            .overlay{display:block;}
            .header{display:flex;}
        }

        @media(max-width:480px){
            .responsive-table td::before{flex: 1 0 50%;}
            .responsive-table td span{flex: 1 0 48%; text-align:right;}
        }

        .empty{text-align:center;padding:40px;color:#64748b;}

        /* PAGINATION */
        .pagination{
            margin:20px 0;
            display:flex;
            justify-content:center;
            gap:10px;
            flex-wrap:wrap;
        }
        .pagination a{
            padding:8px 12px;
            background:#f1f5f9;
            color:#334155;
            border-radius:6px;
            text-decoration:none;
        }
        .pagination a.active{
            background:var(--accent);
            color:#fff;
        }
        .pagination a:hover:not(.active){
            background:#e2e8f0;
        }
    </style>
</head>
<body>

<div class="header">
    <span class="menu-btn" onclick="toggleSidebar()">☰</span>
    <strong>My Leads</strong>
</div>

<div class="overlay" onclick="closeSidebar()"></div>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <h2><?php echo $_SESSION['username']; ?></h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="user_clicks.php">Link Stats</a>
        <a href="user_leads.php">My Leads</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main-content">
        <div class="container">

            <div class="card">
                <h1>My Leads</h1>
                <p class="sub">People who contacted you from your public profile</p>

                <?php if(mysqli_num_rows($leadsRes)==0){ ?>
                    <div class="empty">No leads received yet 🚀</div>
                <?php } else { ?>

                <!-- PAGINATION TOP -->
                <?php if($totalPages>1){ ?>
                <div class="pagination">
                    <?php for($i=1;$i<=$totalPages;$i++){ ?>
                        <a href="?page=<?php echo $i; ?>" class="<?php if($i==$page) echo 'active'; ?>"><?php echo $i; ?></a>
                    <?php } ?>
                </div>
                <?php } ?>

                <div class="table-responsive">
                    <table class="responsive-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Message</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while($l = mysqli_fetch_assoc($leadsRes)){ ?>
                            <tr>
                                <td data-label="Name"><span><?php echo htmlspecialchars($l['name']); ?></span></td>
                                <td data-label="Email"><span><?php echo htmlspecialchars($l['email']); ?></span></td>
                                <td data-label="Phone"><span><?php echo $l['phone'] ?: '-'; ?></span></td>
                                <td data-label="Message"><span><?php echo htmlspecialchars($l['message']); ?></span></td>
                                <td data-label="Date"><span><?php echo date('d M Y, h:i A', strtotime($l['created_at'])); ?></span></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION BOTTOM -->
                <?php if($totalPages>1){ ?>
                <div class="pagination">
                    <?php for($i=1;$i<=$totalPages;$i++){ ?>
                        <a href="?page=<?php echo $i; ?>" class="<?php if($i==$page) echo 'active'; ?>"><?php echo $i; ?></a>
                    <?php } ?>
                </div>
                <?php } ?>

                <?php } ?>

            </div>

        </div>
    </div>

</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.add('active');
    document.querySelector('.overlay').style.display='block';
}
function closeSidebar(){
    document.getElementById('sidebar').classList.remove('active');
    document.querySelector('.overlay').style.display='none';
}
</script>

</body>
</html>
