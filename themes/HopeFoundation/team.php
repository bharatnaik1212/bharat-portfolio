<?php
$page_title = 'Our Team';
$page_description = 'Meet the dedicated team behind Hope Foundation.';
$banner_img = "url('https://picsum.photos/seed/teambanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Our Team</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Team</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-people-fill"></i> Our People</span>
      <h2 class="section-title">The Passionate People Behind Our Mission</h2>
      <p class="section-sub mx-auto">Our team of dedicated professionals and social workers make our mission possible every single day.</p>
    </div>
    <div class="row g-4">
      <?php
      
      $fullTeam = [
        ['name'=>'Bharat N','role'=>'Founder & CEO','img'=>'assets/images/team/10.jpg'],
        ['name'=>'Ravikiran M','role'=>'Program Director','img'=>'assets/images/team/2.jpg'],
        ['name'=>'Tarak B','role'=>'Volunteer Coordinator','img'=>'assets/images/team/9.jpg'],
        ['name'=>'Pradeep K','role'=>'Finance Manager','img'=>'assets/images/team/11.jpg'],
        ['name'=>'Harshan M','role'=>'Field Operations Head','img'=>'assets/images/team/12.jpg'],
        ['name'=>'Vishal N','role'=>'Communications Lead','img'=>'assets/images/team/13.jpg'],
        ['name'=>'Pavan H','role'=>'Healthcare Coordinator','img'=>'assets/images/team/7.jpg'],
        ['name'=>'Aditya P','role'=>'Education Coordinator','img'=>'assets/images/team/8.jpg'],
      ];
      foreach ($fullTeam as $m):
        
      ?>
      
      <div class="col-lg-3 col-md-6" data-aos="fade-up">
        <div class="team-card">
          <div class="img-wrap">
<img src="<?php echo $m['img']; ?>" alt="<?php echo $m['name']; ?>" class="img-fluid">            <div class="team-social">
              <a href="#"><i class="bi bi-facebook"></i></a>
              <a href="#"><i class="bi bi-twitter-x"></i></a>
              <a href="#"><i class="bi bi-linkedin"></i></a>
              <a href="#"><i class="bi bi-envelope-fill"></i></a>
            </div>
          </div>
          <div class="p-3">
            <h5 class="mb-1"><?php echo $m['name']; ?></h5>
            <p class="text-muted small mb-0"><?php echo $m['role']; ?></p>
          </div>
        </div>
      </div>
      
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Join team CTA -->
<section class="bg-light-soft">
  <div class="container">
    <div class="donate-banner" data-aos="zoom-in" style="background:linear-gradient(rgba(20,60,45,.85),rgba(20,60,45,.85)), url('https://picsum.photos/seed/jointeam/1600/700') center/cover;">
      <span class="section-tag" style="background:rgba(255,255,255,.15); color:#fff;"><i class="bi bi-briefcase-fill"></i> Careers</span>
      <h2 class="section-title text-white">Interested In Joining Our Team?</h2>
      <p class="mx-auto" style="max-width:600px; color:#e4ece7;">We're always looking for passionate individuals to join our mission full-time or part-time.</p>
      <a href="contact.php" class="btn-accent mt-3">Contact Us <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
