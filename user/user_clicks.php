<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$user_id = $_SESSION['user_id'];

/* ===== FETCH USER PROFILE ===== */
$profileRes = mysqli_query($conn, "SELECT display_name FROM user_profiles WHERE user_id='$user_id'");
$profile = mysqli_fetch_assoc($profileRes);

/* ===== FETCH LINKS & CLICK STATS ===== */
$linksRes = mysqli_query($conn, "
    SELECT id, title, url, click_count, last_clicked
    FROM user_links
    WHERE user_id='$user_id'
    ORDER BY click_count DESC, title ASC
");

?>
<!DOCTYPE html>
<html>
<head>
    <title>My Links Click Stats</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        /* ================= GLOBAL VARIABLES ================= */
        :root{
            --dark:#0f172a;
            --light:#f8fafc;
            --gray:#64748b;
            --accent:#22c55e;
        }
        *{margin:0;padding:0;box-sizing:border-box;font-family:Inter,Arial}
        body{background:var(--light);color:var(--dark);}
        a{text-decoration:none;}
        /* ================= HEADER ================= */
        .header{
            display:none;
            background:var(--dark);
            color:#fff;
            padding:15px 18px;
            justify-content:space-between;
            align-items:center;
        }
        .menu-btn{font-size:22px;cursor:pointer}
        /* ================= WRAPPER & LAYOUT ================= */
        .wrapper{
            display:flex;
            min-height:100vh;
            transition: all 0.3s;
        }
        /* ================= SIDEBAR ================= */
        .sidebar{
            width:220px;
            background:var(--dark);
            color:#fff;
            padding:25px 20px;
            transition: transform 0.3s ease;
        }
        .sidebar h2{margin-bottom:30px; font-size:18px;}
        .sidebar a{
            display:block;
            color:#cbd5f5;
            text-decoration:none;
            padding:12px 14px;
            border-radius:10px;
            margin-bottom:8px;
            transition:0.2s;
        }
        .sidebar a:hover{background:#1e293b;color:#fff;}
        /* ================= MAIN CONTENT ================= */
        .main-content{flex:1; padding:30px; transition:margin-left 0.3s ease;}
        .controls{width:100%;}
        .container{max-width:900px;margin:0 auto;}
        /* ===== PREMIUM DASHBOARD CARD ===== */
        .main-dashboard {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }
        .main-dashboard h1 {
            font-size: 22px;
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 8px;
        }
        .main-dashboard p {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 20px;
        }
        /* TABLE STYLING */
        .table-wrapper{overflow-x:auto; border-radius:16px;}
        table {
            width:100%;
            border-collapse:collapse;
            min-width:500px;
        }
        th, td{
            padding:14px 18px;
            text-align:left;
            font-size:14px;
            border-bottom:1px solid #e5e7eb;
        }
        th{
            background:#f9fafb;
            font-weight:600;
            color:var(--dark);
            text-transform:uppercase;
            letter-spacing:0.5px;
        }
        tr{transition: all 0.2s ease;}
        tr:hover{background:#f1f5f9;}
        td a.link-btn{
            color: var(--accent);
            font-weight:600;
            text-decoration:none;
            transition:all 0.2s ease;
        }
        td a.link-btn:hover{text-decoration:underline;}
        td span.badge{
            display:inline-block;
            padding:4px 10px;
            border-radius:12px;
            font-size:12px;
            font-weight:600;
            background:#f3f4f6;
            color:var(--dark);
        }
        /* ================= RESPONSIVE ================= */
        @media(max-width:768px){
            .header{display:flex; justify-content:space-between; align-items:center;}
            .sidebar{
                position: fixed;
                top:0;
                left:0;
                height:100vh;
                transform: translateX(-100%);
                z-index:1001;
                overflow-y:auto;
            }
            .sidebar.active{transform: translateX(0);}
            .overlay.active{display:block;}
            .wrapper{flex-direction:column;}
            .main-content{padding:15px;}
            .main-dashboard{padding:20px 18px;}
            table th, table td{padding:12px 10px; font-size:13px;}
        }
        @media(max-width:480px){
            table th, table td{white-space:nowrap;}
        }
        /* OVERLAY */
        .overlay{
            display:none;
            position:fixed;
            top:0;
            left:0;
            width:100vw;
            height:100vh;
            background:rgba(0,0,0,0.4);
            z-index:1000;
        }
    </style>
</head>
<body>

<div class="header">
    <span class="menu-btn" onclick="toggleSidebar()">☰</span>
    <strong>Dashboard</strong>
</div>

<div class="overlay" onclick="closeSidebar()"></div>

<div class="wrapper">

    <!-- SIDEBAR -->
     <div class="sidebar">
        <h2><?php echo $_SESSION['username']; ?></h2>
        <a href="#">Dashboard</a>
        <a href="user_clicks.php">Links</a>
        <a href="user_leads.php">My Leads</a>
        <a href="logout.php">Logout</a>
    </div>
    <!-- MAIN CONTENT -->
    <div class="main-content" id="mainContent">
        <div class="controls">
            <div class="container main-dashboard">
                <h1>My Links Click Stats</h1>
                <p><strong>User:</strong> <?php echo htmlspecialchars($profile['display_name'] ?? $_SESSION['username']); ?></p>
                <div class="table-wrapper">
                  <div class="container main-dashboard">
    <h1>My Links Click Stats</h1>
    <p><strong>User:</strong> <?php echo htmlspecialchars($profile['display_name'] ?? $_SESSION['username']); ?></p>

    <!-- ===== Table ===== -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Link</th>
                    <th>Clicks</th>
                    <th>Last Clicked</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($linksRes) > 0): ?>
                    <?php while($link = mysqli_fetch_assoc($linksRes)): ?>
                        <tr>
                            <td>
                                <a href="click.php?id=<?php echo $link['id']; ?>" target="_blank" class="link-btn">
                                    <?php echo htmlspecialchars($link['title']); ?>
                                </a>
                            </td>
                            <td><?php echo $link['click_count']; ?></td>
                            <td>
                                <?php
                                    echo (!empty($link['last_clicked']))
                                        ? date('Y-m-d H:i:s', strtotime($link['last_clicked']))
                                        : 'Never';
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">No links added yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- ===== Chart Below Table ===== -->
    <div style="margin-top:30px;">
        <canvas id="clickChart" style="width:100%; max-width:800px;"></canvas>
    </div>
</div>

<?php
// Prepare data arrays for chart
$linkTitles = [];
$clickCounts = [];
mysqli_data_seek($linksRes, 0); // reset pointer
while($link = mysqli_fetch_assoc($linksRes)){
    $linkTitles[] = $link['title'];
    $clickCounts[] = (int)$link['click_count'];
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('clickChart').getContext('2d');
const clickChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($linkTitles); ?>,
        datasets: [{
            label: 'Clicks',
            data: <?php echo json_encode($clickCounts); ?>,
            backgroundColor: 'rgba(34, 197, 94, 0.7)',
            borderColor: 'rgba(34,197,94,1)',
            borderWidth: 1,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { enabled: true }
        },
        scales: {
            y: { beginAtZero: true, ticks:{ stepSize: 1 } },
            x: { ticks:{ autoSkip:false } }
        }
    }
});
</script>

                </div>
            </div>
        </div>
    </div>

</div>

<script>
function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}
function closeSidebar(){
    document.querySelector('.sidebar').classList.remove('active');
    document.querySelector('.overlay').classList.remove('active');
}
</script>

</body>
</html>
