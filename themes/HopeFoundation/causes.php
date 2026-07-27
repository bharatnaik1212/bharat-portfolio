<?php
$page_title = 'Our Causes';
$page_description = 'Explore the causes Hope Foundation is actively working on.';
$banner_img = "url('https://picsum.photos/seed/causesbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Our Causes</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Causes</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-hand-holding-heart"></i> Support A Cause</span>
      <h2 class="section-title">Every Cause Needs Your Helping Hand</h2>
      <p class="section-sub mx-auto">Browse our active causes below and choose where your donation makes the biggest impact.</p>
    </div>
    <div class="row g-4">
      <?php
      $allCauses = [
        ['title'=>'Child Education Program','desc'=>'Providing books, uniforms, tuition support and mentorship to underprivileged children so they can stay in school and build a brighter future.','img'=>'causechild2','cat'=>'Education','raised'=>18500,'goal'=>25000],
        ['title'=>'Women Empowerment Drive','desc'=>'Vocational training, sewing machines and micro-loans to help women start their own small businesses and gain financial independence.','img'=>'causewomen2','cat'=>'Empowerment','raised'=>14200,'goal'=>20000],
        ['title'=>'Food Distribution Program','desc'=>'Serving nutritious daily meals to homeless individuals, elderly citizens and disaster-affected families across the country.','img'=>'causefood2','cat'=>'Nutrition','raised'=>22750,'goal'=>30000],
        ['title'=>'Medical Camps & Healthcare','desc'=>'Free health checkups, medicines, and minor surgeries for people in rural and slum communities who lack access to hospitals.','img'=>'causemedical2','cat'=>'Health','raised'=>9800,'goal'=>18000],
        ['title'=>'Clean Water Project','desc'=>'Building bore wells and low-cost water purification units to provide safe drinking water in drought-hit villages.','img'=>'causewater2','cat'=>'Environment','raised'=>11400,'goal'=>16000],
        ['title'=>'Tree Plantation Drive','desc'=>'Planting native trees across degraded lands to restore green cover, support wildlife and fight climate change.','img'=>'causetree2','cat'=>'Environment','raised'=>7600,'goal'=>12000],
        ['title'=>'Disaster Relief Fund','desc'=>'Rapid emergency response including shelter, food and medical aid for communities affected by floods and natural disasters.','img'=>'causedisaster','cat'=>'Relief','raised'=>28900,'goal'=>45000],
        ['title'=>'Animal Welfare Shelter','desc'=>'Rescue, treatment and shelter for abandoned and injured street animals, along with vaccination drives.','img'=>'causeanimal','cat'=>'Welfare','raised'=>5400,'goal'=>10000],
        ['title'=>'Skill Development Center','desc'=>'Free computer literacy, tailoring and carpentry courses to help unemployed youth gain marketable skills.','img'=>'causeskill','cat'=>'Education','raised'=>8300,'goal'=>15000],
        ['title'=>'Senior Citizen Care','desc'=>'Daily meals, medical support and companionship programs for elderly citizens living alone or in care homes.','img'=>'causesenior2','cat'=>'Health','raised'=>6700,'goal'=>14000],
        ['title'=>'Community Development','desc'=>'Building toilets, roads and community centers in underdeveloped villages to improve overall quality of life.','img'=>'causecommunity','cat'=>'Development','raised'=>17200,'goal'=>26000],
        ['title'=>'Winter Blanket Drive','desc'=>'Distributing warm blankets and clothing to homeless families and villagers during harsh winter months.','img'=>'causewinter','cat'=>'Relief','raised'=>4100,'goal'=>8000],
      ];
      foreach ($allCauses as $c):
        $percent = round(($c['raised']/$c['goal'])*100);
      ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="premium-card">
          <div class="card-img">
            <img src="https://picsum.photos/seed/<?php echo $c['img']; ?>/500/350" alt="<?php echo $c['title']; ?>">
            <span class="card-cat-badge"><?php echo $c['cat']; ?></span>
          </div>
          <div class="card-body">
            <h5><?php echo $c['title']; ?></h5>
            <p class="text-muted small mb-2"><?php echo $c['desc']; ?></p>
            <div class="cause-progress"><div class="cause-progress-bar" style="width:<?php echo $percent; ?>%;"></div></div>
            <div class="progress-meta">
              <span>Raised: ₹<?php echo number_format($c['raised']); ?></span>
              <span>Goal: ₹<?php echo number_format($c['goal']); ?></span>
            </div>
            <div class="d-flex gap-2 mt-3">
              <a href="cause-details.php" class="btn-premium-outline flex-fill text-center" style="border-color:var(--clr-primary); color:var(--clr-primary);">View Details</a>
              <a href="donate.php" class="btn-premium flex-fill justify-content-center">Donate</a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
