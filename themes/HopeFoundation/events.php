<?php
$page_title = 'Events';
$page_description = 'Upcoming and past events organized by Hope Foundation.';
$banner_img = "url('https://picsum.photos/seed/eventsbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Events</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Events</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-calendar-event"></i> Upcoming Events</span>
      <h2 class="section-title">Join Us At Our Upcoming Events</h2>
    </div>
    <div class="row g-4 mb-5">
      <?php
      $upcoming = [
        ['title'=>'Annual Charity Marathon','img'=>'evt-marathon','day'=>'12','mon'=>'Sep','loc'=>'Central Park, New Delhi'],
        ['title'=>'Free Medical Health Camp','img'=>'evt-medical','day'=>'25','mon'=>'Sep','loc'=>'Community Hall, Jaipur'],
        ['title'=>'Tree Plantation Weekend','img'=>'evt-tree','day'=>'03','mon'=>'Oct','loc'=>'Green Valley, Pune'],
        ['title'=>'Winter Clothing Donation Drive','img'=>'evt-clothing','day'=>'15','mon'=>'Oct','loc'=>'City Center, Lucknow'],
        ['title'=>'Charity Gala Dinner','img'=>'evt-gala','day'=>'02','mon'=>'Nov','loc'=>'Grand Ballroom, Mumbai'],
        ['title'=>'Blood Donation Camp','img'=>'evt-blood','day'=>'20','mon'=>'Nov','loc'=>'District Hospital, Chennai'],
      ];
      foreach ($upcoming as $ev):
      ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="premium-card">
          <div class="card-img">
            <img src="https://picsum.photos/seed/<?php echo $ev['img']; ?>/500/350" alt="<?php echo $ev['title']; ?>">
            <div class="event-date-badge"><span class="day"><?php echo $ev['day']; ?></span><span class="mon"><?php echo $ev['mon']; ?></span></div>
          </div>
          <div class="card-body">
            <h5><?php echo $ev['title']; ?></h5>
            <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-primary-c"></i> <?php echo $ev['loc']; ?></p>
            <a href="event-details.php" class="btn-premium w-100 justify-content-center">Register Now</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-calendar-check"></i> Past Events</span>
      <h2 class="section-title">A Look Back At Our Past Events</h2>
    </div>
    <div class="row g-4">
      <?php
      $past = [
        ['title'=>'Summer Education Drive 2026','img'=>'evt-past1','day'=>'14','mon'=>'Jun','loc'=>'Learning Center, Delhi'],
        ['title'=>'Flood Relief Camp 2026','img'=>'evt-past2','day'=>'28','mon'=>'May','loc'=>'Bihar Relief Zone'],
        ['title'=>'Women Skill Fair 2026','img'=>'evt-past3','day'=>'10','mon'=>'Apr','loc'=>'Community Center, Jaipur'],
      ];
      foreach ($past as $ev):
      ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="premium-card" style="opacity:.85;">
          <div class="card-img">
            <img src="https://picsum.photos/seed/<?php echo $ev['img']; ?>/500/350" alt="<?php echo $ev['title']; ?>">
            <span class="card-cat-badge" style="background:var(--clr-gray);">Completed</span>
          </div>
          <div class="card-body">
            <h5><?php echo $ev['title']; ?></h5>
            <p class="text-muted small mb-0"><i class="bi bi-geo-alt-fill text-primary-c"></i> <?php echo $ev['loc']; ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
