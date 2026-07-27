<?php
$page_title = 'Become a Volunteer';
$page_description = 'Join Hope Foundation as a volunteer and help us change lives.';
$banner_img = "url('https://picsum.photos/seed/volunteerbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Become a Volunteer</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Volunteers</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Benefits -->
<section>
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6" data-aos="fade-right">
        <span class="section-tag"><i class="bi bi-hand-thumbs-up-fill"></i> Why Volunteer</span>
        <h2 class="section-title">Give Your Time, Change A Life Forever</h2>
        <p class="section-sub mb-4">Volunteering with Hope Foundation is one of the most rewarding ways to give back. Here's what you gain while making a real difference.</p>

        <div class="volunteer-benefit">
          <div class="icon-circle"><i class="bi bi-people-fill"></i></div>
          <div><h6>Meaningful Community Impact</h6><p class="text-muted small mb-0">Directly contribute to programs that transform lives in your community and beyond.</p></div>
        </div>
        <div class="volunteer-benefit">
          <div class="icon-circle"><i class="bi bi-mortarboard-fill"></i></div>
          <div><h6>Skill Development & Training</h6><p class="text-muted small mb-0">Gain leadership, communication and project management experience through hands-on work.</p></div>
        </div>
        <div class="volunteer-benefit">
          <div class="icon-circle"><i class="bi bi-globe"></i></div>
          <div><h6>Global Volunteer Network</h6><p class="text-muted small mb-0">Connect with 3,200+ volunteers across 14 countries who share your passion for change.</p></div>
        </div>
        <div class="volunteer-benefit">
          <div class="icon-circle"><i class="bi bi-award-fill"></i></div>
          <div><h6>Certificates & Recognition</h6><p class="text-muted small mb-0">Receive official certificates and recognition for your volunteering hours and contributions.</p></div>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <img src="https://picsum.photos/seed/volunteerbenefit/650/600" class="rounded-xl" alt="Volunteers at Hope Foundation">
      </div>
    </div>
  </div>
</section>

<!-- Application Form -->
<section class="bg-light-soft">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8" data-aos="fade-up">
        <div class="text-center mb-4">
          <span class="section-tag"><i class="bi bi-pencil-square"></i> Application</span>
          <h2 class="section-title">Volunteer Application Form</h2>
          <p class="section-sub mx-auto">Fill in your details below and our volunteer coordinator will get back to you within 3 business days.</p>
        </div>
        <div class="blog-sidebar-widget">
          <form onsubmit="return false;">
            <div class="row g-3">
              <div class="col-md-6"><input type="text" class="form-control" placeholder="Full Name" required></div>
              <div class="col-md-6"><input type="email" class="form-control" placeholder="Email Address" required></div>
              <div class="col-md-6"><input type="tel" class="form-control" placeholder="Phone Number" required></div>
              <div class="col-md-6">
                <select class="form-select" required>
                  <option value="">Preferred Area of Interest</option>
                  <option>Education Program</option>
                  <option>Medical Camps</option>
                  <option>Food Distribution</option>
                  <option>Event Management</option>
                  <option>Fundraising</option>
                </select>
              </div>
              <div class="col-md-6">
                <select class="form-select" required>
                  <option value="">Availability</option>
                  <option>Weekdays</option>
                  <option>Weekends</option>
                  <option>Flexible</option>
                </select>
              </div>
              <div class="col-md-6"><input type="text" class="form-control" placeholder="City / Location" required></div>
              <div class="col-12"><textarea class="form-control" rows="4" placeholder="Tell us why you'd like to volunteer with us" required></textarea></div>
              <div class="col-12"><button type="submit" class="btn-premium w-100 justify-content-center">Submit Application</button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Volunteer Stories -->
<section>
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-chat-heart-fill"></i> Volunteer Stories</span>
      <h2 class="section-title">Hear From Our Volunteers</h2>
    </div>
    <div class="row g-4">
      <?php
      $stories = [
        ['name'=>'Priya Nair','role'=>'Education Volunteer, 3 Years','img'=>'volstory1','text'=>'Teaching children at the learning center every weekend has been the most fulfilling experience of my life. Watching them grow in confidence is priceless.'],
        ['name'=>'James Carter','role'=>'Medical Camp Volunteer, 2 Years','img'=>'volstory2','text'=>'As a medical student, volunteering at Hope Foundation\'s health camps gave me real-world experience while genuinely helping underserved communities.'],
        ['name'=>'Fatima Ali','role'=>'Event Volunteer, 1 Year','img'=>'volstory3','text'=>'From organizing marathons to relief drives, every event has taught me something new about teamwork, empathy and resilience.'],
      ];
      foreach ($stories as $s):
      ?>
      <div class="col-lg-4" data-aos="fade-up">
        <div class="testimonial-card">
          <i class="bi bi-quote quote-icon"></i>
          <p class="text-muted"><?php echo $s['text']; ?></p>
          <div class="d-flex align-items-center gap-3 mt-3">
            <img src="https://picsum.photos/seed/<?php echo $s['img']; ?>/100/100" alt="<?php echo $s['name']; ?>">
            <div><h6 class="mb-0"><?php echo $s['name']; ?></h6><small class="text-muted"><?php echo $s['role']; ?></small></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
