<?php
include "config/db.php";

if(!isset($_GET['username'])){
    die("User not found");
}

$username = mysqli_real_escape_string($conn,$_GET['username']);

/* ===== GET USER ===== */
$userRes = mysqli_query($conn,
    "SELECT id,username FROM users WHERE username='$username'"
);

if(mysqli_num_rows($userRes)==0){
    die("User not found");
}

$user = mysqli_fetch_assoc($userRes);
$user_id = $user['id'];

/* ===== PROFILE ===== */
$profileRes = mysqli_query($conn,
    "SELECT * FROM user_profiles WHERE user_id='$user_id'"
);
$profile = mysqli_fetch_assoc($profileRes);

/* ===== ACTIVE LINKS ONLY ===== */
$linksRes = mysqli_query($conn,
    "SELECT * FROM user_links
     WHERE user_id='$user_id' AND is_active=1
     ORDER BY position"
);
/* ===== ACTIVE PROMOTIONS ===== */
$promoRes = mysqli_query($conn,"
    SELECT * FROM user_promotions
    WHERE user_id='$user_id' AND is_active=1
    ORDER BY position,id DESC
");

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
<title><?php echo htmlspecialchars($profile['display_name'] ?? $username); ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="css/public.css">
</head>

<body>

<div class="public-wrapper">

    <?php if(!empty($profile['cover_image'])){ ?>
        <div class="cover">
            <img src="uploads/<?php echo $profile['cover_image']; ?>">
        </div>
    <?php } ?>

    <div class="profile">
        <?php if(!empty($profile['profile_image'])){ ?>
            <img src="uploads/<?php echo $profile['profile_image']; ?>">
        <?php } ?>

        <h2><?php echo htmlspecialchars($profile['display_name'] ?? $username); ?></h2>
        <p><?php echo htmlspecialchars($profile['bio'] ?? ''); ?></p>
    </div>
<?php if(mysqli_num_rows($promoRes) > 0){ ?>
<div class="promotions">

<?php while($p = mysqli_fetch_assoc($promoRes)){ ?>
    <a href="<?php echo htmlspecialchars($p['action_link'] ?? '#'); ?>"
       target="_blank"
       class="promo-card">

        <?php if(!empty($p['image'])){ ?>
            <img src="uploads/promotions/<?php echo htmlspecialchars($p['image']); ?>">
        <?php } ?>

        <div class="promo-info">
            <strong><?php echo htmlspecialchars($p['title']); ?></strong>

            <?php if(!empty($p['type'])){ ?>
                <span><?php echo ucfirst($p['type']); ?></span>
            <?php } ?>

            <?php if(!empty($p['button_text'])){ ?>
                <div class="promo-btn">
                    <?php echo htmlspecialchars($p['button_text']); ?>
                </div>
            <?php } ?>
        </div>

    </a>
<?php } ?>

</div>
<?php } ?>

    <div class="icons">
        <?php while($l=mysqli_fetch_assoc($linksRes)){
            if(isset($iconMap[$l['icon']])){
                $ic=$iconMap[$l['icon']];
        ?>
<a href="click.php?id=<?php echo $l['id']; ?>"
   target="_blank"
   style="background:<?php echo $ic['color']; ?>">
            <i class="<?php echo $ic['class']; ?>"></i>
        </a>
        <?php }} ?>
    </div>

    <div class="links">
        <?php
        mysqli_data_seek($linksRes,0);
        while($l=mysqli_fetch_assoc($linksRes)){ ?>
<a href="click.php?id=<?php echo $l['id']; ?>"
   target="_blank"
   class="link-btn">
                <?php echo htmlspecialchars($l['title']); ?>
            </a>
        <?php } ?>
    </div>
<?php if(($profile['lead_form_enabled'] ?? 1)==1){ ?>

<div class="lead-box">
    <h3>Contact Me</h3>

    <?php if(isset($_GET['sent'])){ ?>
        <p style="color:green;">Message sent successfully ✅</p>
    <?php } ?>

    <form action="save_lead.php" method="post">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="phone" placeholder="Phone (optional)">
        <textarea name="message" placeholder="Message"></textarea>

        <button type="submit">Send Message</button>
    </form>
</div>

<?php } ?>


</div>
<!-- QR CODE SECTION -->
<?php include "config/base_url.php"; ?>

<img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?php
echo urlencode(BASE_URL.'/qr.php?u='.$user['username']);
?>">

</body>
</html>
