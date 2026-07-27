<?php
$page_title = 'About Us';
$page_description = 'Learn about Hope Foundation\'s history, mission, vision and core values.';
$banner_img = "url('https://picsum.photos/seed/aboutbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>About Hope Foundation</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">About Us</li>
      </ol>
    </nav>
  </div>
</div>

<!-- History -->
<section>
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6" data-aos="fade-right">
        <img src="https://picsum.photos/seed/abouthistory/650/500" class="rounded-xl" alt="Our History">
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <span class="section-tag"><i class="bi bi-clock-history"></i> Our History</span>
        <h2 class="section-title">A Journey That Began With One Small Act of Kindness</h2>
        <p class="text-muted">Hope Foundation was founded in 2008 by a small group of friends who pooled their savings to run a single feeding program for 50 families in a drought-hit village. What started as a weekend initiative soon grew into a full-fledged, nationally registered non-profit organization.</p>
        <p class="text-muted">Today, we operate across 14 countries, run more than 40 active projects, and are supported by over 3,200 dedicated volunteers and 40,000 generous donors. Our work spans education, healthcare, women empowerment, clean water, disaster relief and community development.</p>
      </div>
    </div>
  </div>
</section>

<!-- Mission / Vision / Values -->
<section class="bg-light-soft">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4" data-aos="fade-up">
        <div class="icon-box text-start h-100">
          <div class="icon-circle"><i class="bi bi-bullseye"></i></div>
          <h5>Our Mission</h5>
          <p class="text-muted mb-0">To restore dignity, opportunity and hope to underserved communities through sustainable education, healthcare and livelihood programs.</p>
        </div>
      </div>
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="icon-box text-start h-100">
          <div class="icon-circle"><i class="bi bi-eye-fill"></i></div>
          <h5>Our Vision</h5>
          <p class="text-muted mb-0">A world where every child has access to education, every woman has economic independence, and every family lives with dignity.</p>
        </div>
      </div>
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="icon-box text-start h-100">
          <div class="icon-circle"><i class="bi bi-gem"></i></div>
          <h5>Core Values</h5>
          <p class="text-muted mb-0">Transparency, compassion, accountability and community-driven action guide every decision and program we run.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Timeline -->
<section>
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-signpost-split-fill"></i> Milestones</span>
      <h2 class="section-title">Our Achievements Timeline</h2>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="timeline">
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2008</div><h5>Foundation Established</h5><p class="text-muted">Launched our first feeding program serving 50 families in a small village.</p></div>
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2011</div><h5>Registered as National NGO</h5><p class="text-muted">Officially registered as a non-profit and expanded to 3 states.</p></div>
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2014</div><h5>First Learning Center Opened</h5><p class="text-muted">Opened our flagship education center, enrolling 300+ children in year one.</p></div>
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2017</div><h5>Women Empowerment Program</h5><p class="text-muted">Vocational training centers launched across 5 states, training 1,200 women.</p></div>
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2020</div><h5>Disaster Relief at Scale</h5><p class="text-muted">Provided emergency relief and shelter to 60,000+ flood-affected families.</p></div>
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2023</div><h5>International Expansion</h5><p class="text-muted">Began operations in 8 new countries through partner organizations.</p></div>
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2026</div><h5>14 Countries, 3,200+ Volunteers</h5><p class="text-muted">Reached our largest scale yet, with active programs across 14 nations.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Achievements stats -->
<section class="stats-section">
  <div class="container">
    <div class="row gy-4 text-center">
      <div class="col-lg-3 col-6"><div class="stat-box"><i class="bi bi-award-fill"></i><div class="num"><span class="counter-num" data-count="18">0</span></div><p>National Awards</p></div></div>
      <div class="col-lg-3 col-6"><div class="stat-box"><i class="bi bi-building"></i><div class="num"><span class="counter-num" data-count="65">0</span></div><p>Learning Centers</p></div></div>
      <div class="col-lg-3 col-6"><div class="stat-box"><i class="bi bi-heart-pulse-fill"></i><div class="num"><span class="counter-num" data-count="210">0</span></div><p>Medical Camps</p></div></div>
      <div class="col-lg-3 col-6"><div class="stat-box"><i class="bi bi-tree-fill"></i><div class="num"><span class="counter-num" data-count="95000">0</span></div><p>Trees Planted</p></div></div>
    </div>
  </div>
</section>

<!-- Team preview -->
<section>
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-people-fill"></i> Leadership</span>
      <h2 class="section-title">Meet Our Core Team</h2>
    </div>
    <div class="row g-4">
      <?php
      $team = [
        ['name'=>'David Miller','role'=>'Founder & CEO','img'=>'team1'],
        ['name'=>'Sarah Johnson','role'=>'Program Director','img'=>'team2'],
        ['name'=>'Michael Lee','role'=>'Volunteer Coordinator','img'=>'team3'],
        ['name'=>'Emma Wilson','role'=>'Finance Manager','img'=>'team4'],
      ];
      foreach ($team as $m):
      ?>
      <div class="col-lg-3 col-md-6" data-aos="fade-up">
        <div class="team-card">
          <div class="img-wrap">
            <img src="https://picsum.photos/seed/<?php echo $m['img']; ?>/400/450" alt="<?php echo $m['name']; ?>">
            <div class="team-social">
              <a href="#"><i class="bi bi-facebook"></i></a>
              <a href="#"><i class="bi bi-twitter-x"></i></a>
              <a href="#"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>
          <div class="p-3"><h5 class="mb-1"><?php echo $m['name']; ?></h5><p class="text-muted small mb-0"><?php echo $m['role']; ?></p></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4"><a href="team.php" class="btn-premium">View Full Team <i class="bi bi-arrow-right"></i></a></div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
