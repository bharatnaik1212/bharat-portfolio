<?php
$page_title = 'Cause Details';
$page_description = 'Details of the Child Education Program cause by Hope Foundation.';
$banner_img = "url('https://picsum.photos/seed/causedetailbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Child Education Program</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="causes.php">Causes</a></li>
        <li class="breadcrumb-item active">Cause Details</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-8" data-aos="fade-up">
        <img src="https://picsum.photos/seed/causedetailmain/900/500" class="rounded-xl mb-4" alt="Child Education Program">
        <span class="section-tag"><i class="bi bi-mortarboard-fill"></i> Education</span>
        <h2 class="section-title">Give Every Child The Right To Learn And Dream Big</h2>
        <p class="text-muted">Millions of children across rural and urban slum communities are forced to drop out of school due to poverty. Our Child Education Program provides free tuition support, school supplies, uniforms and nutritious mid-day meals to over 12,500 children across 65 learning centers nationwide.</p>
        <p class="text-muted">Beyond academics, we also focus on digital literacy, extracurricular activities and mental wellness support to ensure children grow into confident, capable individuals ready to break the cycle of poverty for their families.</p>

        <div class="row g-4 my-4">
          <div class="col-md-6">
            <img src="https://picsum.photos/seed/causedetail2/500/350" class="rounded-xl" alt="Classroom">
          </div>
          <div class="col-md-6">
            <img src="https://picsum.photos/seed/causedetail3/500/350" class="rounded-xl" alt="Children studying">
          </div>
        </div>

        <h4 class="mt-4">How Your Donation Helps</h4>
        <ul class="about-list list-unstyled">
          <li><i class="bi bi-check-circle-fill"></i> ₹25 provides a full school supply kit for one child.</li>
          <li><i class="bi bi-check-circle-fill"></i> ₹60 sponsors one month of tuition and mid-day meals.</li>
          <li><i class="bi bi-check-circle-fill"></i> ₹150 funds a full term of digital literacy classes.</li>
          <li><i class="bi bi-check-circle-fill"></i> ₹500 helps set up a mini classroom library.</li>
        </ul>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="blog-sidebar-widget">
          <h5 class="mb-3">Campaign Progress</h5>
          <div class="cause-progress"><div class="cause-progress-bar" style="width:74%;"></div></div>
          <div class="progress-meta mb-3"><span>Raised: ₹18,500</span><span>Goal: ₹25,000</span></div>
          <a href="donate.php" class="btn-premium w-100 justify-content-center mb-3">Donate To This Cause</a>
          <div class="d-flex justify-content-between text-muted small">
            <span><i class="bi bi-people-fill text-primary-c"></i> 842 Donors</span>
            <span><i class="bi bi-clock text-primary-c"></i> 22 Days Left</span>
          </div>
        </div>

        <div class="blog-sidebar-widget">
          <h5 class="mb-3">Organizer</h5>
          <div class="d-flex align-items-center gap-3">
            <img src="https://picsum.photos/seed/team1/100/100" class="rounded-circle" style="width:60px;height:60px;object-fit:cover;" alt="Organizer">
            <div>
              <h6 class="mb-0">David Miller</h6>
              <small class="text-muted">Founder & CEO</small>
            </div>
          </div>
        </div>

        <div class="blog-sidebar-widget">
          <h5 class="mb-3">Related Causes</h5>
          <ul class="footer-links">
            <li><a href="cause-details.php"><i class="bi bi-chevron-right"></i> Women Empowerment Drive</a></li>
            <li><a href="cause-details.php"><i class="bi bi-chevron-right"></i> Skill Development Center</a></li>
            <li><a href="cause-details.php"><i class="bi bi-chevron-right"></i> Community Development</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
