<?php
$page_title = 'Page Not Found';
$page_description = 'The page you are looking for could not be found.';
require_once __DIR__ . '/includes/header.php';
?>

<section class="error-404">
  <div class="container">
    <img src="https://picsum.photos/seed/error404/300/220" class="rounded-xl mx-auto mb-4" alt="404" style="opacity:.85;">
    <h1 data-aos="zoom-in">404</h1>
    <h3 class="mb-3">Oops! Page Not Found</h3>
    <p class="text-muted mx-auto mb-4" style="max-width:500px;">The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
    <a href="index.php" class="btn-premium"><i class="bi bi-house-door-fill"></i> Back To Homepage</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
