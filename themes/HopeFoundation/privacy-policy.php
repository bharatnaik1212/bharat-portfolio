<?php
$page_title = 'Privacy Policy';
$page_description = 'Hope Foundation privacy policy - how we collect, use and protect your information.';
$banner_img = "url('https://picsum.photos/seed/privacybanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Privacy Policy</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Privacy Policy</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 legal-content" data-aos="fade-up">
        <p class="text-muted">Last updated: July 2026</p>
        <p>Hope Foundation ("we", "us", "our") is committed to protecting the privacy of our donors, volunteers and website visitors. This Privacy Policy explains how we collect, use, and safeguard your personal information.</p>

        <h3>1. Information We Collect</h3>
        <p>We may collect personal information such as your name, email address, phone number, mailing address, and payment details when you make a donation, register for an event, or fill out a form on our website.</p>

        <h3>2. How We Use Your Information</h3>
        <ul>
          <li>To process donations and issue tax receipts.</li>
          <li>To communicate updates about our programs, events and impact reports.</li>
          <li>To respond to inquiries submitted through our contact form.</li>
          <li>To improve our website and services based on visitor behavior.</li>
        </ul>

        <h3>3. Data Protection</h3>
        <p>We implement industry-standard security measures, including encryption, to protect your personal and payment information from unauthorized access, alteration, or disclosure.</p>

        <h3>4. Sharing of Information</h3>
        <p>We do not sell, rent, or trade your personal information to third parties. Information may only be shared with trusted service providers who assist us in operations such as payment processing, strictly under confidentiality agreements.</p>

        <h3>5. Cookies</h3>
        <p>Our website may use cookies to enhance user experience and analyze site traffic. You can choose to disable cookies through your browser settings at any time.</p>

        <h3>6. Your Rights</h3>
        <p>You have the right to access, correct, or request deletion of your personal data at any time by contacting us at <?php echo SITE_EMAIL; ?>.</p>

        <h3>7. Changes to This Policy</h3>
        <p>We may update this Privacy Policy periodically. Any changes will be posted on this page with an updated revision date.</p>

        <h3>8. Contact Us</h3>
        <p>If you have any questions about this Privacy Policy, please contact us at <?php echo SITE_EMAIL; ?> or call <?php echo SITE_PHONE; ?>.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
