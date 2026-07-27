<?php
$page_title = 'Contact Us';
$page_description = 'Get in touch with Hope Foundation - address, phone, email and contact form.';
$banner_img = "url('https://picsum.photos/seed/contactbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Contact Us</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Contact</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="row g-4 mb-5">
      <div class="col-lg-3 col-md-6" data-aos="fade-up">
        <div class="contact-info-card">
          <div class="icon-circle mx-auto"><i class="bi bi-geo-alt-fill"></i></div>
          <h6>Our Address</h6>
          <p class="text-muted small mb-0"><?php echo SITE_ADDRESS; ?></p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="contact-info-card">
          <div class="icon-circle mx-auto"><i class="bi bi-telephone-fill"></i></div>
          <h6>Phone Number</h6>
          <p class="text-muted small mb-0"><?php echo SITE_PHONE; ?><br><?php echo SITE_PHONE_2; ?></p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-info-card">
          <div class="icon-circle mx-auto"><i class="bi bi-envelope-fill"></i></div>
          <h6>Email Address</h6>
          <p class="text-muted small mb-0"><?php echo SITE_EMAIL; ?><br><?php echo SITE_EMAIL_SUPPORT; ?></p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="contact-info-card">
          <div class="icon-circle mx-auto"><i class="bi bi-clock-fill"></i></div>
          <h6>Office Hours</h6>
          <p class="text-muted small mb-0"><?php echo SITE_HOURS; ?><br>Sunday: Closed</p>
        </div>
      </div>
    </div>

    <div class="row gy-5">
      <div class="col-lg-6" data-aos="fade-right">
        <span class="section-tag"><i class="bi bi-chat-dots-fill"></i> Get In Touch</span>
        <h2 class="section-title">Send Us A Message</h2>
        <p class="section-sub mb-4">Have a question about donating, volunteering or our programs? Fill out the form below and our team will respond within 24 hours.</p>

        <div id="formAlert" class="alert d-none"></div>

        <form id="contactForm" novalidate>
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="col-md-6">
              <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>
            <div class="col-md-6">
              <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
            </div>
            <div class="col-md-6">
              <select name="subject" class="form-select" required>
                <option value="">Select Subject</option>
                <option>General Inquiry</option>
                <option>Donation Question</option>
                <option>Volunteering</option>
                <option>Partnership</option>
                <option>Media & Press</option>
              </select>
            </div>
            <div class="col-12">
              <textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea>
            </div>
            <div class="col-12">
              <button type="submit" id="contactSubmitBtn" class="btn-premium w-100 justify-content-center">
                <i class="bi bi-send-fill"></i> Send Message
              </button>
            </div>
          </div>
        </form>
      </div>

      <div class="col-lg-6" data-aos="fade-left">
        <div class="map-wrap mb-4">
          <div class="map-placeholder">
            <i class="bi bi-map-fill"></i>
            <p class="mb-0">Google Map Placeholder<br><?php echo SITE_ADDRESS; ?></p>
          </div>
        </div>
        <div class="blog-sidebar-widget mb-0">
          <h5 class="mb-3">Follow Us On Social Media</h5>
          <div class="footer-social" style="justify-content:flex-start;">
            <a href="<?php echo SOCIAL_FACEBOOK; ?>" style="background:rgba(30,158,90,.1); color:var(--clr-primary);"><i class="bi bi-facebook"></i></a>
            <a href="<?php echo SOCIAL_TWITTER; ?>" style="background:rgba(30,158,90,.1); color:var(--clr-primary);"><i class="bi bi-twitter-x"></i></a>
            <a href="<?php echo SOCIAL_INSTAGRAM; ?>" style="background:rgba(30,158,90,.1); color:var(--clr-primary);"><i class="bi bi-instagram"></i></a>
            <a href="<?php echo SOCIAL_LINKEDIN; ?>" style="background:rgba(30,158,90,.1); color:var(--clr-primary);"><i class="bi bi-linkedin"></i></a>
            <a href="<?php echo SOCIAL_YOUTUBE; ?>" style="background:rgba(30,158,90,.1); color:var(--clr-primary);"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
