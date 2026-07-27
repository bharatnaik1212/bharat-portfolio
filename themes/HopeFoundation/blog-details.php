<?php
$page_title = 'Blog Details';
$page_description = 'How Clean Water Projects Transform Rural Villages - Hope Foundation blog.';
$banner_img = "url('https://picsum.photos/seed/blogdetailbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>How Clean Water Projects Transform Rural Villages</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
        <li class="breadcrumb-item active">Blog Details</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-8" data-aos="fade-up">
        <img src="https://picsum.photos/seed/blogdetailmain/900/500" class="rounded-xl mb-4" alt="Clean Water Project">
        <div class="blog-meta mb-3"><i class="bi bi-calendar3"></i> Aug 12, 2026 &nbsp; <i class="bi bi-person-fill"></i> David Miller &nbsp; <i class="bi bi-chat-fill"></i> 24 Comments</div>

        <p class="text-muted">Access to clean drinking water remains one of the biggest challenges facing rural communities today. In many villages we work with, women and children walk several kilometers every day just to fetch water that is often contaminated and unsafe to drink.</p>
        <p class="text-muted">Over the past three years, Hope Foundation has installed solar-powered water purification units in over 50 villages, providing safe drinking water to more than 40,000 people. These units are low-maintenance, environmentally friendly, and managed by trained local committees to ensure long-term sustainability.</p>

        <img src="https://picsum.photos/seed/blogdetailmid/900/400" class="rounded-xl my-4" alt="Water purification unit">

        <h4>The Ripple Effect on Health &amp; Education</h4>
        <p class="text-muted">Since the installation of these units, local health centers have reported a significant drop in waterborne diseases such as cholera and typhoid. School attendance has also improved, as children—especially girls—no longer need to spend hours fetching water and can attend classes instead.</p>
        <blockquote class="border-start border-4 ps-4 py-2 my-4" style="border-color:var(--clr-primary)!important;">
          <p class="mb-0 fst-italic text-muted">"For the first time in my life, I don't have to worry about my children falling sick from the water we drink. This project has given us hope for a healthier future." - Village Resident, Rajasthan</p>
        </blockquote>
        <p class="text-muted">We remain committed to expanding this program to 50 more villages over the next two years, and we invite you to be part of this journey by supporting our Clean Water Project.</p>

        <div class="d-flex align-items-center gap-2 mt-4">
          <span class="fw-semibold">Share:</span>
          <a href="#" class="footer-social a"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-twitter-x"></i></a>
          <a href="#"><i class="bi bi-linkedin"></i></a>
          <a href="#"><i class="bi bi-whatsapp"></i></a>
        </div>

        <!-- Comments -->
        <div class="mt-5">
          <h4 class="mb-4">Comments (2)</h4>
          <div class="d-flex gap-3 mb-4">
            <img src="https://picsum.photos/seed/comment1/80/80" class="rounded-circle" style="width:55px;height:55px;object-fit:cover;" alt="Commenter">
            <div>
              <h6 class="mb-1">Laura Bennett <small class="text-muted fw-normal">- Aug 13, 2026</small></h6>
              <p class="text-muted mb-0">This is such inspiring work. Thank you for sharing the real impact behind the numbers!</p>
            </div>
          </div>
          <div class="d-flex gap-3 mb-4">
            <img src="https://picsum.photos/seed/comment2/80/80" class="rounded-circle" style="width:55px;height:55px;object-fit:cover;" alt="Commenter">
            <div>
              <h6 class="mb-1">Arjun Patel <small class="text-muted fw-normal">- Aug 14, 2026</small></h6>
              <p class="text-muted mb-0">Just donated to the Clean Water Project after reading this. Keep up the amazing work!</p>
            </div>
          </div>
        </div>

        <!-- Leave comment -->
        <div class="blog-sidebar-widget mt-4">
          <h5 class="mb-3">Leave a Comment</h5>
          <form onsubmit="return false;">
            <div class="row g-3">
              <div class="col-md-6"><input type="text" class="form-control" placeholder="Your Name" required></div>
              <div class="col-md-6"><input type="email" class="form-control" placeholder="Your Email" required></div>
              <div class="col-12"><textarea class="form-control" rows="4" placeholder="Your Comment" required></textarea></div>
              <div class="col-12"><button class="btn-premium">Post Comment</button></div>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="blog-sidebar-widget">
          <h5 class="mb-3">About The Author</h5>
          <div class="d-flex align-items-center gap-3">
            <img src="https://picsum.photos/seed/team1/100/100" class="rounded-circle" style="width:60px;height:60px;object-fit:cover;" alt="David Miller">
            <div><h6 class="mb-0">David Miller</h6><small class="text-muted">Founder & CEO</small></div>
          </div>
        </div>
        <div class="blog-sidebar-widget">
          <h5 class="mb-3">Categories</h5>
          <ul class="list-unstyled blog-cat-list">
            <li><a href="#" class="text-dark">Education</a> <span class="badge bg-light text-dark">12</span></li>
            <li><a href="#" class="text-dark">Health</a> <span class="badge bg-light text-dark">9</span></li>
            <li><a href="#" class="text-dark">Environment</a> <span class="badge bg-light text-dark">7</span></li>
          </ul>
        </div>
        <div class="blog-sidebar-widget">
          <h5 class="mb-3">Recent Posts</h5>
          <?php
          $recent = [
            ['title'=>'5 Ways To Support Child Education','img'=>'blogp2','date'=>'Aug 05, 2026'],
            ['title'=>'Behind The Scenes: Medical Camp','img'=>'blogp3','date'=>'Jul 28, 2026'],
          ];
          foreach ($recent as $r):
          ?>
          <div class="recent-post">
            <img src="https://picsum.photos/seed/<?php echo $r['img']; ?>/100/100" alt="<?php echo $r['title']; ?>">
            <div><h6 class="mb-1" style="font-size:.9rem;"><a href="blog-details.php" class="text-dark"><?php echo $r['title']; ?></a></h6><small class="text-muted"><?php echo $r['date']; ?></small></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
