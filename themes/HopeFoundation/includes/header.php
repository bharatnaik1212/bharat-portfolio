<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
<meta name="description" content="<?php echo isset($page_description) ? $page_description : SITE_TAGLINE; ?>">
<meta name="author" content="<?php echo SITE_AUTHOR; ?>">

<!-- Favicon -->
<link rel="icon" href="assets/images/favicon.png">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- AOS Animation -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css">

<!-- Custom Stylesheet -->
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ================= PRELOADER ================= -->
<div id="preloader">
    <div class="preloader-heart">
        <i class="bi bi-heart-fill"></i>
    </div>
</div>

<!-- ================= TOP BAR ================= -->
<div class="top-bar d-none d-lg-block">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="top-bar-left">
            <span><i class="bi bi-geo-alt-fill"></i> <?php echo SITE_ADDRESS; ?></span>
            <span><i class="bi bi-envelope-fill"></i> <?php echo SITE_EMAIL; ?></span>
        </div>
        <div class="top-bar-right d-flex align-items-center">
            <span class="me-3"><i class="bi bi-clock-fill"></i> <?php echo SITE_HOURS; ?></span>
            <a href="<?php echo SOCIAL_FACEBOOK; ?>"><i class="bi bi-facebook"></i></a>
            <a href="<?php echo SOCIAL_TWITTER; ?>"><i class="bi bi-twitter-x"></i></a>
            <a href="<?php echo SOCIAL_INSTAGRAM; ?>"><i class="bi bi-instagram"></i></a>
            <a href="<?php echo SOCIAL_LINKEDIN; ?>"><i class="bi bi-linkedin"></i></a>
            <a href="<?php echo SOCIAL_YOUTUBE; ?>"><i class="bi bi-youtube"></i></a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/navbar.php'; ?>
