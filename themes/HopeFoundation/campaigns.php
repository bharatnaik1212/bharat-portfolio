<?php
$page_title = 'Campaigns';
$page_description = 'Support our active fundraising campaigns at Hope Foundation.';
$banner_img = "url('https://picsum.photos/seed/campaignsbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Our Campaigns</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Campaigns</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-megaphone-fill"></i> Fundraising</span>
      <h2 class="section-title">Active Campaigns Making An Impact</h2>
      <p class="section-sub mx-auto">Join hundreds of donors already supporting these time-sensitive campaigns.</p>
    </div>
    <div class="row g-4">
      <?php
      $campaigns = [
        ['title'=>'Build a School in Rampur Village','img'=>'campschool2','desc'=>'Constructing a fully-equipped primary school for 400 children who currently walk 8km to the nearest school.','raised'=>42000,'goal'=>60000,'days'=>18,'volunteers'=>64],
        ['title'=>'Winter Relief for Flood Victims','img'=>'campflood2','desc'=>'Emergency blankets, food kits and temporary shelter for over 3,000 families displaced by seasonal floods.','raised'=>27500,'goal'=>35000,'days'=>9,'volunteers'=>112],
        ['title'=>'Senior Citizen Care Home','img'=>'campsenior2','desc'=>'Building a dedicated care facility offering shelter, meals and medical support for 150 elderly citizens.','raised'=>15800,'goal'=>40000,'days'=>32,'volunteers'=>38],
        ['title'=>'Mobile Medical Van Initiative','img'=>'campmedical2','desc'=>'Launching mobile medical vans to deliver free healthcare to 20 remote villages with no hospital access.','raised'=>31200,'goal'=>50000,'days'=>27,'volunteers'=>76],
        ['title'=>'Clean Water for 50 Villages','img'=>'campwater2','desc'=>'Installing solar-powered water purification units across 50 drought-affected villages.','raised'=>19800,'goal'=>34000,'days'=>41,'volunteers'=>52],
        ['title'=>'Girl Child Scholarship Fund','img'=>'campgirl','desc'=>'Full scholarships covering tuition, books and hostel fees for 500 girls pursuing higher education.','raised'=>38700,'goal'=>55000,'days'=>15,'volunteers'=>89],
      ];
      foreach ($campaigns as $cp):
        $p = round(($cp['raised']/$cp['goal'])*100);
      ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="premium-card">
          <div class="card-img"><img src="https://picsum.photos/seed/<?php echo $cp['img']; ?>/500/350" alt="<?php echo $cp['title']; ?>"></div>
          <div class="card-body">
            <h5><?php echo $cp['title']; ?></h5>
            <p class="text-muted small mb-2"><?php echo $cp['desc']; ?></p>
            <div class="cause-progress"><div class="cause-progress-bar" style="width:<?php echo $p; ?>%;"></div></div>
            <div class="progress-meta mb-3"><span>₹<?php echo number_format($cp['raised']); ?> raised</span><span><?php echo $p; ?>% of ₹<?php echo number_format($cp['goal']); ?></span></div>
            <div class="d-flex justify-content-between small text-muted mb-3">
              <span><i class="bi bi-people-fill text-primary-c"></i> <?php echo $cp['volunteers']; ?> Volunteers</span>
              <span><i class="bi bi-clock text-primary-c"></i> <?php echo $cp['days']; ?> Days Left</span>
            </div>
            <a href="donate.php" class="btn-premium w-100 justify-content-center">Support This Campaign</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
