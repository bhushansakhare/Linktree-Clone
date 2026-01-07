<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$usersRes = mysqli_query($conn,"
    SELECT
        u.id,
        u.username,
        u.email,
        u.status,
        u.created_at,
        (SELECT COUNT(*) FROM user_links l WHERE l.user_id = u.id) AS total_links
    FROM users u
    ORDER BY u.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<link rel="stylesheet" href="../css/dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="dashboard">
<?php include "sidebar.php"; ?>

<div class="main-content">
<?php include "header.php"; ?>

<main>
<h1 class="page-title">Users Management</h1>

<div class="table-container">
<table>
<thead>
<tr>
<th>User</th>
<th>Email</th>
<th>Links</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>

<?php while($u = mysqli_fetch_assoc($usersRes)): ?>
<tr id="userRow<?php echo $u['id']; ?>">
<td>@<?php echo htmlspecialchars($u['username']); ?></td>
<td><?php echo htmlspecialchars($u['email']); ?></td>
<td><?php echo $u['total_links']; ?></td>

<td>
<span class="<?php echo $u['status'] ? 'text-green' : 'text-red'; ?>">
<?php echo $u['status'] ? 'Active' : 'Blocked'; ?>
</span>
</td>

<td style="display:flex;gap:10px">

<!-- PREVIEW -->
<a href="../@<?php echo $u['username']; ?>" target="_blank" title="Preview">
<i class="fa-solid fa-eye"></i>
</a>

<!-- BLOCK / UNBLOCK -->
<i class="fa-solid <?php echo $u['status']?'fa-ban':'fa-check'; ?>"
   style="cursor:pointer;color:<?php echo $u['status']?'#ef4444':'#22c55e'; ?>"
   onclick="toggleUser(<?php echo $u['id']; ?>)">
</i>

<!-- DELETE -->
<i class="fa-solid fa-trash"
   style="cursor:pointer;color:#ef4444"
   onclick="deleteUser(<?php echo $u['id']; ?>)">
</i>

</td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

</main>
</div>
</div>

<script>
function toggleUser(id){
    fetch("ajax/toggle_user.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + id
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success'){
            location.reload(); // UI refresh
        } else {
            alert(data.message);
        }
    })
    .catch(err => {
        alert("Request failed");
        console.error(err);
    });
}

function deleteUser(id){
    if(!confirm("Delete this user permanently?")) return;

    fetch("ajax/delete_user.php?id="+id)
    .then(r=>r.text())
    .then(()=>{
        document.getElementById("userRow"+id).remove();
    });
}
</script>

</body>
</html>
