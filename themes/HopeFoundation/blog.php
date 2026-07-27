<?php
$page_title = 'Blog';
$page_description = 'Latest news, stories and updates from Hope Foundation.';
$banner_img = "url('https://picsum.photos/seed/blogbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Our Blog</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Blog</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-8">
        <div class="row g-4">
          <?php
          $blogs = [
            ['title'=>'How Clean Water Projects Transform Rural Villages','img'=>'blogp1','date'=>'Aug 12, 2026','author'=>'David Miller','cat'=>'Environment','excerpt'=>'Discover how our water purification units are reducing disease and improving daily life in remote villages across the region.'],
            ['title'=>'5 Ways You Can Support Child Education Today','img'=>'blogp2','date'=>'Aug 05, 2026','author'=>'Sarah Johnson','cat'=>'Education','excerpt'=>'From book donations to online mentorship, here are simple ways anyone can support underprivileged children right now.'],
            ['title'=>'Behind the Scenes: Our Annual Medical Camp','img'=>'blogp3','date'=>'Jul 28, 2026','author'=>'Michael Lee','cat'=>'Health','excerpt'=>'A look at how volunteers and doctors came together to provide free healthcare to over 2,000 villagers this year.'],
            ['title'=>'The Real Impact of Women Empowerment Programs','img'=>'blogp4','date'=>'Jul 15, 2026','author'=>'Emma Wilson','cat'=>'Empowerment','excerpt'=>'Meet three women whose lives changed forever after joining our vocational training initiative.'],
            ['title'=>'Why Tree Plantation Drives Matter More Than Ever','img'=>'blogp5','date'=>'Jul 02, 2026','author'=>'Robert Brown','cat'=>'Environment','excerpt'=>'Our tree plantation drive has crossed 95,000 trees planted. Here is why every sapling counts.'],
            ['title'=>'A Day in the Life of a Food Distribution Volunteer','img'=>'blogp6','date'=>'Jun 20, 2026','author'=>'Olivia Davis','cat'=>'Nutrition','excerpt'=>'Follow our volunteer team as they prepare and distribute over 2,000 meals in a single day.'],
          ];
          foreach ($blogs as $b):
          ?>
          <div class="col-md-6" data-aos="fade-up">
            <div class="premium-card">
              <div class="card-img">
                <img src="https://picsum.photos/seed/<?php echo $b['img']; ?>/500/350" alt="<?php echo $b['title']; ?>">
                <span class="card-cat-badge"><?php echo $b['cat']; ?></span>
              </div>
              <div class="card-body">
                <div class="blog-meta mb-2"><i class="bi bi-calendar3"></i> <?php echo $b['date']; ?> &nbsp; <i class="bi bi-person-fill"></i> <?php echo $b['author']; ?></div>
                <h5><?php echo $b['title']; ?></h5>
                <p class="text-muted small"><?php echo $b['excerpt']; ?></p>
                <a href="blog-details.php" class="fw-semibold text-primary-c">Read More <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <nav class="mt-5" data-aos="fade-up">
          <ul class="pagination justify-content-center">
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">Next</a></li>
          </ul>
        </nav>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <div class="blog-sidebar-widget" data-aos="fade-up">
          <h5 class="mb-3">Search Blog</h5>
          <div class="input-group">
            <input type="text" class="form-control" placeholder="Search articles...">
            <button class="btn-premium" style="border-radius:0 8px 8px 0;"><i class="bi bi-search"></i></button>
          </div>
        </div>

        <div class="blog-sidebar-widget" data-aos="fade-up">
          <h5 class="mb-3">Categories</h5>
          <ul class="list-unstyled blog-cat-list">
            <li><a href="#" class="text-dark">Education</a> <span class="badge bg-light text-dark">12</span></li>
            <li><a href="#" class="text-dark">Health</a> <span class="badge bg-light text-dark">9</span></li>
            <li><a href="#" class="text-dark">Environment</a> <span class="badge bg-light text-dark">7</span></li>
            <li><a href="#" class="text-dark">Empowerment</a> <span class="badge bg-light text-dark">6</span></li>
            <li><a href="#" class="text-dark">Nutrition</a> <span class="badge bg-light text-dark">5</span></li>
          </ul>
        </div>

        <div class="blog-sidebar-widget" data-aos="fade-up">
          <h5 class="mb-3">Recent Posts</h5>
          <?php
          $recent = [
            ['title'=>'How Clean Water Projects Transform Villages','img'=>'blogp1','date'=>'Aug 12, 2026'],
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

        <div class="blog-sidebar-widget" data-aos="fade-up">
          <h5 class="mb-3">Popular Tags</h5>
          <div class="d-flex flex-wrap gap-2">
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">Education</a>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">Charity</a>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">Volunteers</a>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">Health</a>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">Water</a>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">Women</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
