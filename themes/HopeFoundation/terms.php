<?php
$page_title = 'Terms & Conditions';
$page_description = 'Terms and conditions for using the Hope Foundation website and services.';
$banner_img = "url('https://picsum.photos/seed/termsbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Terms &amp; Conditions</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Terms &amp; Conditions</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 legal-content" data-aos="fade-up">
        <p class="text-muted">Last updated: July 2026</p>
        <p>By accessing and using the Hope Foundation website, you agree to comply with and be bound by the following terms and conditions. Please review them carefully.</p>

        <h3>1. Use of Website</h3>
        <p>This website is provided for informational purposes about our programs, events, and to facilitate donations and volunteer sign-ups. You agree not to misuse the website or attempt to gain unauthorized access to its systems.</p>

        <h3>2. Donations</h3>
        <p>All donations made through this website are voluntary and non-refundable except in cases of processing errors, which will be reviewed on a case-by-case basis. Donation receipts will be issued for tax purposes where applicable.</p>

        <h3>3. Volunteer Applications</h3>
        <p>Submitting a volunteer application does not guarantee placement. All applicants are subject to review and, where required, background verification before being assigned to a program.</p>

        <h3>4. Intellectual Property</h3>
        <p>All content on this website, including text, images, logos and graphics, is the property of Hope Foundation unless otherwise stated, and may not be reproduced without written permission.</p>

        <h3>5. Third-Party Links</h3>
        <p>Our website may contain links to third-party websites. Hope Foundation is not responsible for the content or privacy practices of these external sites.</p>

        <h3>6. Limitation of Liability</h3>
        <p>Hope Foundation shall not be held liable for any indirect, incidental, or consequential damages arising from the use of this website or reliance on any information provided herein.</p>

        <h3>7. Changes to Terms</h3>
        <p>We reserve the right to update these Terms & Conditions at any time. Continued use of the website after changes are posted constitutes acceptance of the revised terms.</p>

        <h3>8. Governing Law</h3>
        <p>These terms shall be governed by and construed in accordance with the laws applicable in the jurisdiction where Hope Foundation is registered.</p>

        <h3>9. Contact Us</h3>
        <p>For any questions regarding these Terms & Conditions, please reach out to us at <?php echo SITE_EMAIL; ?>.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
