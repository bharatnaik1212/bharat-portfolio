<?php
$page_title = 'Testimonials';
$page_description = 'Read what donors, volunteers and beneficiaries say about Hope Foundation.';
$banner_img = "url('https://picsum.photos/seed/testimonialbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Testimonials</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Testimonials</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-chat-quote-fill"></i> Voices of Hope</span>
      <h2 class="section-title">What Donors, Volunteers &amp; Families Say</h2>
    </div>
    <div class="row g-4">
      <?php
      $allTestimonials = [
        ['name'=>'Anita Sharma','loc'=>'Delhi, India','img'=>'tt1','text'=>'Hope Foundation changed my daughter\'s life by giving her access to quality education. We are forever grateful for their support and kindness.'],
        ['name'=>'Rajesh Kumar','loc'=>'Jaipur, India','img'=>'tt2','text'=>'The medical camp organized in our village saved my father\'s life. The volunteers were caring, professional and truly dedicated to helping us.'],
        ['name'=>'Sunita Devi','loc'=>'Pune, India','img'=>'tt3','text'=>'Thanks to the vocational training program, I now run my own tailoring business and support my entire family with dignity and pride.'],
        ['name'=>'John Anderson','loc'=>'London, UK','img'=>'tt4','text'=>'As a long-time donor, I appreciate how transparent Hope Foundation is with fund utilization. Every report is detailed and trustworthy.'],
        ['name'=>'Meera Iyer','loc'=>'Chennai, India','img'=>'tt5','text'=>'Volunteering with the food distribution team has been life-changing for me personally. The team truly cares about the communities they serve.'],
        ['name'=>'Carlos Mendes','loc'=>'Lisbon, Portugal','img'=>'tt6','text'=>'I sponsored a child\'s education two years ago and receiving her progress updates has been one of the most rewarding experiences of my life.'],
        ['name'=>'Fatima Sheikh','loc'=>'Lucknow, India','img'=>'tt7','text'=>'The clean water project brought safe drinking water to our entire village for the first time. Waterborne diseases have dropped significantly.'],
        ['name'=>'Grace Thompson','loc'=>'Toronto, Canada','img'=>'tt8','text'=>'Their disaster relief response during the floods was fast, organized and compassionate. I\'m proud to be a monthly donor.'],
        ['name'=>'Vikram Singh','loc'=>'Mumbai, India','img'=>'tt9','text'=>'The senior citizen care program gives my elderly mother companionship and medical support that our family alone could not provide.'],
      ];
      foreach ($allTestimonials as $t):
      ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="testimonial-card">
          <i class="bi bi-quote quote-icon"></i>
          <p class="text-muted"><?php echo $t['text']; ?></p>
          <div class="d-flex align-items-center gap-3 mt-3">
            <img src="https://picsum.photos/seed/<?php echo $t['img']; ?>/100/100" alt="<?php echo $t['name']; ?>">
            <div>
              <h6 class="mb-0"><?php echo $t['name']; ?></h6>
              <small class="text-muted"><?php echo $t['loc']; ?></small>
              <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
