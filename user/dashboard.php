<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$user_id = $_SESSION['user_id'];

/* ===== FETCH PROFILE ===== */
$profileRes = mysqli_query($conn, "SELECT * FROM user_profiles WHERE user_id='$user_id'");
$profile = mysqli_fetch_assoc($profileRes);

/* ===== FETCH LINKS ===== */
/* ===== FETCH LINKS (ONLY ACTIVE – PREVIEW + REORDER) ===== */
$linksRes = mysqli_query(
    $conn,
    "SELECT * FROM user_links
     WHERE user_id='$user_id' AND is_active=1
     ORDER BY position"
);
$activePromoRes = mysqli_query($conn,"
    SELECT * FROM user_promotions
    WHERE user_id='$user_id' AND is_active=1
    ORDER BY position,id DESC
");

/* ===== FETCH ALL LINKS (SHOW / HIDE CONTROL) ===== */
$allLinksRes = mysqli_query(
    $conn,
    "SELECT * FROM user_links
     WHERE user_id='$user_id'
     ORDER BY position"
);


/* ===== ICON MAP ===== */
$iconMap = [
    'instagram' => ['class'=>'fab fa-instagram', 'color'=>'#E1306C'],
    'youtube'   => ['class'=>'fab fa-youtube',   'color'=>'#FF0000'],
    'whatsapp'  => ['class'=>'fab fa-whatsapp',  'color'=>'#25D366'],
    'facebook'  => ['class'=>'fab fa-facebook-f','color'=>'#1877F2'],
    'twitter'   => ['class'=>'fab fa-twitter',   'color'=>'#1DA1F2'],
    'link'      => ['class'=>'fas fa-link',      'color'=>'#0f172a']
];
?>
<!DOCTYPE html>
<html>
<head>
<title>Linktree Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../css/userdashbaord.css">

</head>
<body>

<!-- HEADER -->
<div class="header">
    <span class="menu-btn" onclick="toggleSidebar()">☰</span>
    <strong>Dashboard</strong>
</div>

<!-- OVERLAY FOR MOBILE -->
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

    <!-- CONTROLS -->
    <div class="controls">

        <div class="section">
            <h3>Profile</h3>
            <form action="save_profile.php" method="post" enctype="multipart/form-data">
                <input type="text" name="display_name" value="<?php echo $profile['display_name'] ?? ''; ?>" placeholder="Name" required>
                <input type="text" name="bio" value="<?php echo $profile['bio'] ?? ''; ?>" placeholder="Bio">
                <input type="file" name="profile_image">
                <input type="file" name="cover_image">
                <button>Save</button>
            </form>
        </div>
       <div class="section">
    <h3>Lead Form Settings</h3>

    <label class="switch">
        <input type="checkbox"
               id="leadToggle"
               <?php if(($profile['lead_form_enabled'] ?? 1)==1) echo 'checked'; ?>
               onchange="toggleLeadForm(this.checked)">
        <span class="slider"></span>
        Enable Lead Capture Form
    </label>

    <small style="color:#64748b; display:block; margin-top:5px;">
        Turn OFF if you don't want visitors to contact you
    </small>
</div>
<?php
// Automatically get the current host (localhost or live domain)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST']; // localhost or live domain
$publicProfileUrl = $protocol . "://" . $host . "/linktree/@" . $_SESSION['username'];
?>

<div class="section">
    <h3>Public Profile</h3>

    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        <input type="text"
               id="publicProfileLink"
               value="<?= $publicProfileUrl ?>"
               readonly
               style="flex:1">

        <a href="<?= $publicProfileUrl ?>"
           target="_blank"
           class="btn-preview">
            <i class="fa-solid fa-eye"></i> View
        </a>
    </div>

    <small style="color:#64748b;margin-top:6px;display:block">
        Share this link with anyone to view your profile
    </small>
</div>

<button onclick="copyProfileLink()">Copy</button>


        <div class="section">
            <h3>Add Link</h3>
            <form action="add_link.php" method="post">
                <input type="text" name="title" placeholder="Title" required>
                <input type="url" name="url" placeholder="URL" required>
                <select name="icon" required>
                    <option value="">Select Icon</option>
                    <option value="instagram">Instagram</option>
                    <option value="youtube">YouTube</option>
                    <option value="whatsapp">WhatsApp</option>
                    <option value="facebook">Facebook</option>
                    <option value="twitter">Twitter</option>
                    <option value="link">Website</option>
                </select>
                <button>Add</button>
            </form>
        </div>
<div class="section">
<h3>Your Links (Show / Hide)</h3>

<?php
mysqli_data_seek($allLinksRes,0);
while($l = mysqli_fetch_assoc($allLinksRes)){
?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">

    <span><?php echo $l['title']; ?></span>

    <div style="display:flex;gap:12px">
        <!-- EDIT -->
        <i class="fa-solid fa-pen"
           style="cursor:pointer;color:#3b82f6"
           onclick="openEditModal(
               <?php echo $l['id']; ?>,
               '<?php echo addslashes($l['title']); ?>',
               '<?php echo addslashes($l['url']); ?>',
               '<?php echo $l['icon']; ?>'
           )">
        </i>

        <!-- SHOW / HIDE -->
        <i class="fa-solid <?php echo $l['is_active'] ? 'fa-eye' : 'fa-eye-slash'; ?>"
           style="cursor:pointer;color:<?php echo $l['is_active']?'#22c55e':'#ef4444'; ?>"
           onclick="toggleLink(<?php echo $l['id']; ?>, this)">
        </i>

        <!-- DELETE -->
        <i class="fa-solid fa-trash"
           style="cursor:pointer;color:#ef4444"
           onclick="deleteLink(<?php echo $l['id']; ?>)">
        </i>
    </div>

</div>

<?php } ?>

</div>

        <div class="section">
            <h3>Reorder Links</h3>
            <div id="linksSortable">
                <?php
                mysqli_data_seek($linksRes, 0);
                while($l = mysqli_fetch_assoc($linksRes)){
                ?>
                    <div class="drag-item" data-id="<?php echo $l['id']; ?>">
                        <span class="drag-handle">☰</span>
                        <?php echo $l['title']; ?>
                    </div>
                <?php } ?>
            </div>
        </div>

    </div>
<div class="section">
    <h3>Your Promotions</h3>
      <button onclick="openAddPromotionModal()" class="btn-add">
        ➕ Add New Promotion
    </button>
<?php
$promoRes = mysqli_query($conn,"
SELECT * FROM user_promotions
WHERE user_id='$user_id'
ORDER BY position,id DESC
");

while($p = mysqli_fetch_assoc($promoRes)){
?>
<div class="promo-row">

    <img src="../uploads/promotions/<?php echo $p['image']; ?>" width="70"
         style="border-radius:10px">

    <div style="flex:1">
        <strong><?php echo $p['title']; ?></strong><br>
        <small><?php echo ucfirst($p['type']); ?></small>
    </div>

    <div style="display:flex;gap:12px">
        <i class="fa-solid <?php echo $p['is_active']?'fa-eye':'fa-eye-slash'; ?>"
           onclick="togglePromotion(<?php echo $p['id']; ?>,this)"
           style="cursor:pointer;color:#22c55e"></i>

        <i class="fa-solid fa-trash"
           onclick="deletePromotion(<?php echo $p['id']; ?>)"
           style="cursor:pointer;color:#ef4444"></i>
           <i class="fa-solid fa-pen"
   style="cursor:pointer;color:#3b82f6"
   onclick="openEditPromoModalMain(
    <?php echo $p['id']; ?>,
    '<?php echo addslashes($p['title']); ?>',
    '<?php echo addslashes($p['description']); ?>',
    '<?php echo addslashes($p['action_link']); ?>',
    '<?php echo $p['image']; ?>'
)">
</i>

    </div>

</div>
<?php } ?>
</div>

    <!-- PREVIEW -->
    <div class="preview">
        <div class="phone">

            <div class="avatar">
                <?php if(!empty($profile['profile_image'])){ ?>
                    <img src="../uploads/<?php echo $profile['profile_image']; ?>">
                <?php } ?>
            </div>

            <h4><?php echo $profile['display_name'] ?? 'Your Name'; ?></h4>
            <p><?php echo $profile['bio'] ?? 'Your bio'; ?></p>

            <div class="icon-row">
                <?php
                mysqli_data_seek($linksRes, 0);
                while($l = mysqli_fetch_assoc($linksRes)){
                    if(isset($iconMap[$l['icon']])){
                        $ic = $iconMap[$l['icon']];
                ?>
<a href="<?php echo $l['url']; ?>"
   target="_blank"
   class="preview-icon"
   data-id="<?php echo $l['id']; ?>"
   style="background:<?php echo $ic['color']; ?>">
                    <i class="<?php echo $ic['class']; ?>"></i>
                </a>
                <?php }} ?>
            </div>

            <?php if(!empty($profile['cover_image'])){ ?>
                <div class="bio-image">
                    <img src="../uploads/<?php echo $profile['cover_image']; ?>">
                </div>
            <?php } ?>

            <?php
            mysqli_data_seek($linksRes, 0);
            while($l = mysqli_fetch_assoc($linksRes)){ ?>
<a href="<?php echo $l['url']; ?>"
   target="_blank"
   class="link-btn preview-link"
   data-id="<?php echo $l['id']; ?>">
                    <?php echo $l['title']; ?>
                </a>
            <?php } ?>
<?php if ($activePromoRes && mysqli_num_rows($activePromoRes) > 0): ?>
   <?php while ($p = mysqli_fetch_assoc($activePromoRes)): ?>
<a href="<?= htmlspecialchars($p['action_link']) ?>"
   target="_blank"
   class="promo-card"
   data-id="<?= $p['id'] ?>"> <!-- add this line -->
    <img src="../uploads/promotions/<?= htmlspecialchars($p['image']) ?>">
    <div class="promo-info">
        <strong><?= htmlspecialchars($p['title']) ?></strong>
        <span><?= ucfirst($p['type']) ?></span>
    </div>
</a>
<?php endwhile; ?>

<?php endif; ?>

<?php if(($profile['lead_form_enabled'] ?? 1)==1){ ?>
    <div class="lead-box-preview" id="previewLeadForm">
        <h4>📩 Contact Me</h4>
        <p>Leave your details below</p>

        <input type="text" placeholder="Your Name" disabled>
        <input type="email" placeholder="Your Email" disabled>
        <textarea placeholder="Message" disabled></textarea>

        <button disabled>Send Message</button>
    </div>
<?php } ?>
<?php include "../config/base_url.php"; ?>

<img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?php
echo urlencode(BASE_URL.'/qr.php?u='.$_SESSION['username']);
?>" style="width:160px;border-radius:14px">
<a href="https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=<?php
echo urlencode(BASE_URL.'/qr.php?u='.$_SESSION['username']);
?>"
download
class="btn-preview">
⬇ Download QR
</a>



        </div>

    </div>

</div> <!-- wrapper -->
<div id="editModal" class="modal">
  <div class="modal-box">
    <h3>Edit Link</h3>

    <input type="hidden" id="edit_id">

    <input type="text" id="edit_title" placeholder="Title">
    <input type="url" id="edit_url" placeholder="URL">

    <select id="edit_icon">
        <option value="instagram">Instagram</option>
        <option value="youtube">YouTube</option>
        <option value="whatsapp">WhatsApp</option>
        <option value="facebook">Facebook</option>
        <option value="twitter">Twitter</option>
        <option value="link">Website</option>
    </select>

    <button onclick="saveEdit()">Save</button>
    <button onclick="closeEditModal()">Cancel</button>
  </div>
</div>
<!-- Add Promotion Modal -->
<div id="addPromoModal" class="modal">
  <div class="modal-content">
    <h3>Add Promotion</h3>

    <form id="addPromoForm" action="save_promotion.php" method="post" enctype="multipart/form-data">

        <input type="text" name="title" placeholder="Product / Video Title" required>

        <textarea name="description" placeholder="Short description"></textarea>

        <select name="type">
            <option value="product">Product</option>
            <option value="video">Video</option>
            <option value="service">Service</option>
            <option value="offer">Offer</option>
        </select>

        <input type="file" name="image" accept="image/*" required>

        <input type="url" name="action_link" placeholder="Action Link (YouTube / Buy / Website)">

        <input type="text" name="button_text" placeholder="Button Text (Buy Now / Watch / Visit)">

        <div class="modal-buttons">
            <button type="submit" class="btn-submit">Add Promotion</button>
            <button type="button" class="btn-cancel" onclick="closeAddPromotionModal()">Cancel</button>
        </div>

    </form>
  </div>
</div>
<!-- Edit Promotion Modal -->
<div id="editPromoModalMain" class="modal">
  <div class="modal-box">
    <h3>Edit Promotion</h3>
    <input type="hidden" id="editPromoIdMain">

    <label>Title</label>
    <input type="text" id="editPromoTitleMain" placeholder="Promotion Title">

    <label>Description</label>
    <textarea id="editPromoDescriptionMain" placeholder="Short description"></textarea>

    <label>Action Link</label>
    <input type="url" id="editPromoActionLinkMain" placeholder="Action Link">

    <label>Image</label>
    <input type="file" id="editPromoImageMain">
    <div id="currentPromoImageMain" style="margin:8px 0">
        <img src="" id="editPromoImgPreviewMain" style="width:100px; border-radius:8px">
    </div>

    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:15px">
      <button onclick="saveEditPromoMain()" class="btn btn-primary">Save</button>
      <button onclick="closeEditPromoModalMain()" class="btn">Cancel</button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="../js/userdashboard.js"></script>
</body>
</html>
