<?php
$page_title = 'Home';
$page_description = 'Hope Foundation - Together We Can Change Lives. Join us in empowering children, women and communities.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ================= HERO SLIDER ================= -->
<div id="heroCarousel" class="carousel slide hero-slider" data-bs-ride="carousel" data-bs-loop="true">
  <div class="carousel-inner h-100">

    <div class="carousel-item active h-100">
      <div class="hero-slide" style="background-image:url('https://picsum.photos/seed/heroeducation/1920/1080');">
        <div class="container">
          <div class="hero-content" data-aos="fade-up">
            <span class="tag">Education For Every Child</span>
            <h1>Give a Child the Gift of Education &amp; a Brighter Future</h1>
            <p>Over 12,000 underprivileged children have received quality education, school supplies, and mentorship through our nationwide learning centers.</p>
            <div class="d-flex flex-wrap gap-3">
              <a href="donate.php" class="btn-premium">Donate Now <i class="bi bi-arrow-right"></i></a>
              <a href="volunteers.php" class="btn-premium-outline">Become Volunteer</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="carousel-item h-100">
      <div class="hero-slide" style="background-image:url('https://picsum.photos/seed/herowomen/1920/1080');">
        <div class="container">
          <div class="hero-content" data-aos="fade-up">
            <span class="tag">Women Empowerment</span>
            <h1>Empowering Women to Build Independent &amp; Dignified Lives</h1>
            <p>Our vocational training and micro-finance programs have helped over 5,400 women start their own small businesses and support their families.</p>
            <div class="d-flex flex-wrap gap-3">
              <a href="donate.php" class="btn-premium">Donate Now <i class="bi bi-arrow-right"></i></a>
              <a href="volunteers.php" class="btn-premium-outline">Become Volunteer</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="carousel-item h-100">
      <div class="hero-slide" style="background-image:url('https://picsum.photos/seed/herofood/1920/1080');">
        <div class="container">
          <div class="hero-content" data-aos="fade-up">
            <span class="tag">Food &amp; Relief Distribution</span>
            <h1>No One Should Sleep Hungry. Help Us Feed the Needy</h1>
            <p>We serve over 80,000 warm meals every month to homeless families, disaster-hit communities and elderly citizens across the country.</p>
            <div class="d-flex flex-wrap gap-3">
              <a href="donate.php" class="btn-premium">Donate Now <i class="bi bi-arrow-right"></i></a>
              <a href="volunteers.php" class="btn-premium-outline">Become Volunteer</a>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="hero-nav-btn"><i class="bi bi-chevron-left"></i></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="hero-nav-btn"><i class="bi bi-chevron-right"></i></span>
  </button>

  <div class="carousel-indicators">
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
  </div>
</div>

<!-- ================= ABOUT ================= -->
<section class="about-section">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6" data-aos="fade-right">
        <div class="about-img-wrap">
          <img src="https://picsum.photos/seed/aboutchildren/650/560" alt="Children at Hope Foundation" class="rounded-xl">
          <div class="about-experience-badge">
            <h2>17+</h2>
            <p>Years of Service</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <span class="section-tag"><i class="bi bi-heart-fill"></i> About Hope Foundation</span>
        <h2 class="section-title">We Are Dedicated To Bringing Positive &amp; Lasting Change</h2>
        <p class="section-sub mb-4">Founded in 2008, Hope Foundation is a registered non-profit organization working across education, healthcare, women empowerment and disaster relief. Our story began with a single feeding program in a small village and has since grown into a nationwide movement of hope.</p>
        <ul class="list-unstyled about-list">
          <li><i class="bi bi-check-circle-fill"></i> Our Mission: To restore dignity and opportunity to underserved communities.</li>
          <li><i class="bi bi-check-circle-fill"></i> Our Vision: A world where every child, woman and family thrives.</li>
          <li><i class="bi bi-check-circle-fill"></i> 100% transparent use of every donation received.</li>
        </ul>
        <a href="about.php" class="btn-premium mt-3">Read More About Us <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- ================= STATISTICS ================= -->
<section class="stats-section">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-2 col-md-4 col-6">
        <div class="stat-box" data-aos="fade-up">
          <i class="bi bi-emoji-smile"></i>
          <div class="num"><span class="counter-num" data-count="12500">0</span>+</div>
          <p>Children Helped</p>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="stat-box" data-aos="fade-up" data-aos-delay="100">
          <i class="bi bi-people-fill"></i>
          <div class="num"><span class="counter-num" data-count="3200">0</span>+</div>
          <p>Volunteers</p>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="stat-box" data-aos="fade-up" data-aos-delay="200">
          <i class="bi bi-egg-fried"></i>
          <div class="num"><span class="counter-num" data-count="980000">0</span>+</div>
          <p>Meals Served</p>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="stat-box" data-aos="fade-up" data-aos-delay="300">
          <i class="bi bi-kanban-fill"></i>
          <div class="num"><span class="counter-num" data-count="420">0</span>+</div>
          <p>Projects Completed</p>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="stat-box" data-aos="fade-up" data-aos-delay="400">
          <i class="bi bi-globe-americas"></i>
          <div class="num"><span class="counter-num" data-count="14">0</span></div>
          <p>Countries Reached</p>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="stat-box" data-aos="fade-up" data-aos-delay="500">
          <i class="bi bi-currency-dollar"></i>
          <div class="num">₹<span class="counter-num" data-count="800000">0</span></div>
          <p>Donations Received</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= CAUSES ================= -->
<section class="causes-section bg-light-soft">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-hand-holding-heart"></i> Our Causes</span>
      <h2 class="section-title">Causes We Are Passionate About</h2>
      <p class="section-sub mx-auto">Every contribution, big or small, helps us build stronger and self-reliant communities.</p>
    </div>
    <div class="row g-4">
      <?php
      $causes = [
        ['title'=>'Child Education Program','desc'=>'Providing books, uniforms and quality schooling to underprivileged children.','img'=>'causechild','cat'=>'Education','raised'=>18500,'goal'=>25000],
        ['title'=>'Women Empowerment Drive','desc'=>'Vocational training and micro-loans to help women start their own livelihoods.','img'=>'causewomen','cat'=>'Empowerment','raised'=>14200,'goal'=>20000],
        ['title'=>'Food Distribution Program','desc'=>'Serving nutritious meals to homeless families and disaster-affected communities.','img'=>'causefood','cat'=>'Nutrition','raised'=>22750,'goal'=>30000],
        ['title'=>'Medical Camps &amp; Healthcare','desc'=>'Free health checkups, medicines and surgeries for rural and slum communities.','img'=>'causemedical','cat'=>'Health','raised'=>9800,'goal'=>18000],
        ['title'=>'Clean Water Project','desc'=>'Building wells and water purification units in drought-hit villages.','img'=>'causewater','cat'=>'Environment','raised'=>11400,'goal'=>16000],
        ['title'=>'Tree Plantation Drive','desc'=>'Planting native trees to restore green cover and fight climate change.','img'=>'causetree','cat'=>'Environment','raised'=>7600,'goal'=>12000],
      ];
      foreach ($causes as $c):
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
            <a href="donate.php" class="btn-premium w-100 mt-3 justify-content-center">Donate Now</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= CAMPAIGNS ================= -->
<section class="campaigns-section">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-megaphone-fill"></i> Active Campaigns</span>
      <h2 class="section-title">Our Ongoing Fundraising Campaigns</h2>
    </div>
    <div class="row g-4">
      <?php
      $campaigns = [
        ['title'=>'Build a School in Rampur','img'=>'campschool','raised'=>42000,'goal'=>60000,'days'=>18],
        ['title'=>'Winter Relief for Flood Victims','img'=>'campflood','raised'=>27500,'goal'=>35000,'days'=>9],
        ['title'=>'Senior Citizen Care Home','img'=>'campsenior','raised'=>15800,'goal'=>40000,'days'=>32],
      ];
      foreach ($campaigns as $cp):
        $p = round(($cp['raised']/$cp['goal'])*100);
      ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="premium-card">
          <div class="card-img"><img src="https://picsum.photos/seed/<?php echo $cp['img']; ?>/500/350" alt="<?php echo $cp['title']; ?>"></div>
          <div class="card-body">
            <h5><?php echo $cp['title']; ?></h5>
            <div class="cause-progress"><div class="cause-progress-bar" style="width:<?php echo $p; ?>%;"></div></div>
            <div class="progress-meta mb-2">
              <span>₹<?php echo number_format($cp['raised']); ?> raised</span>
              <span><?php echo $p; ?>%</span>
            </div>
            <div class="d-flex justify-content-between small text-muted mb-3">
              <span><i class="bi bi-bullseye"></i> Goal: ₹<?php echo number_format($cp['goal']); ?></span>
              <span><i class="bi bi-clock"></i> <?php echo $cp['days']; ?> days left</span>
            </div>
            <a href="campaigns.php" class="btn-premium w-100 justify-content-center">Support Campaign</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= WHY CHOOSE US ================= -->
<section class="why-choose-section bg-light-soft">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-patch-check-fill"></i> Why Choose Us</span>
      <h2 class="section-title">Reasons Donors Around The World Trust Us</h2>
    </div>
    <div class="row g-4">
      <?php
      $why = [
        ['icon'=>'bi-shield-check','title'=>'Transparent Process','desc'=>'Every donation is tracked and reported with complete transparency.'],
        ['icon'=>'bi-patch-check','title'=>'Verified NGO','desc'=>'Officially registered and audited non-profit organization.'],
        ['icon'=>'bi-heart-pulse','title'=>'Trusted by Donors','desc'=>'Over 40,000 donors across 14 countries support our mission.'],
        ['icon'=>'bi-mortarboard','title'=>'Experienced Team','desc'=>'A dedicated team of experienced volunteers and social workers.'],
        ['icon'=>'bi-lock','title'=>'Secure Donations','desc'=>'Bank-level encryption keeps every transaction 100% secure.'],
        ['icon'=>'bi-globe','title'=>'Global Reach','desc'=>'Active projects running across 14 countries and growing.'],
      ];
      foreach ($why as $w):
      ?>
      <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up">
        <div class="icon-box">
          <div class="icon-circle"><i class="bi <?php echo $w['icon']; ?>"></i></div>
          <h5><?php echo $w['title']; ?></h5>
          <p class="small text-muted mb-0"><?php echo $w['desc']; ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= OUR IMPACT TIMELINE ================= -->
<section class="impact-section">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-graph-up-arrow"></i> Our Journey</span>
      <h2 class="section-title">Our Impact Over The Years</h2>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="timeline">
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2008</div><h5>Foundation Established</h5><p class="text-muted">Started with a single feeding program serving 50 families in a small village.</p></div>
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2012</div><h5>Education Initiative Launched</h5><p class="text-muted">Opened our first learning center, enrolling over 300 children.</p></div>
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2016</div><h5>Women Empowerment Program</h5><p class="text-muted">Launched vocational training centers across 5 states.</p></div>
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2020</div><h5>Disaster Relief Expansion</h5><p class="text-muted">Provided emergency relief to over 60,000 flood-affected families.</p></div>
          <div class="timeline-item" data-aos="fade-up"><div class="timeline-year">2024</div><h5>Global Recognition</h5><p class="text-muted">Expanded operations to 14 countries with over 3,200 active volunteers.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= GALLERY PREVIEW ================= -->
<section class="gallery-preview bg-light-soft">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-images"></i> Gallery</span>
      <h2 class="section-title">Moments That Define Our Journey</h2>
    </div>
    <div class="row g-3">
      <?php
      $galleryPreview = ['gal1','gal2','gal3','gal4','gal5','gal6','gal7','gal8'];
      foreach ($galleryPreview as $i => $g):
      ?>
      <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in">
        <div class="gallery-item mb-0">
          <img src="https://picsum.photos/seed/<?php echo $g; ?>/400/400" alt="Gallery Image <?php echo $i+1; ?>">
          <div class="gallery-overlay"><i class="bi bi-zoom-in"></i></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4"><a href="gallery.php" class="btn-premium">View Full Gallery <i class="bi bi-arrow-right"></i></a></div>
  </div>
</section>

<!-- ================= UPCOMING EVENTS ================= -->
<section class="events-section">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-calendar-event"></i> Upcoming Events</span>
      <h2 class="section-title">Join Our Upcoming Events</h2>
    </div>
    <div class="row g-4">
      <?php
      $homeEvents = [
        ['title'=>'Annual Charity Marathon','img'=>'eventmarathon','day'=>'12','mon'=>'Sep','loc'=>'Central Park, New Delhi'],
        ['title'=>'Free Medical Health Camp','img'=>'eventmedical','day'=>'25','mon'=>'Sep','loc'=>'Community Hall, Jaipur'],
        ['title'=>'Tree Plantation Weekend','img'=>'eventtree','day'=>'03','mon'=>'Oct','loc'=>'Green Valley, Pune'],
      ];
      foreach ($homeEvents as $ev):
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
  </div>
</section>

<!-- ================= VOLUNTEER CTA ================= -->
<section class="volunteer-section bg-light-soft">
  <div class="container">
    <div class="volunteer-cta row g-0 align-items-center" data-aos="fade-up">
      <div class="col-lg-6">
        <img src="https://picsum.photos/seed/volunteerjoin/700/500" alt="Join as Volunteer" class="w-100 h-100">
      </div>
      <div class="col-lg-6 p-5">
        <span class="section-tag" style="background:rgba(255,255,255,.15); color:#fff;"><i class="bi bi-hand-thumbs-up-fill"></i> Join Us</span>
        <h2 class="section-title text-white">Become a Volunteer &amp; Make a Real Difference</h2>
        <p class="mb-4" style="color:#dbe6f0;">Give your time and skills to help transform lives. No contribution is too small when it comes from the heart.</p>
        <a href="volunteers.php" class="btn-accent">Join As Volunteer <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- ================= TESTIMONIALS ================= -->
<section class="testimonials-section">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-chat-quote-fill"></i> Testimonials</span>
      <h2 class="section-title">What People Say About Us</h2>
    </div>
    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php
        $testimonials = [
          [['name'=>'Anita Sharma','loc'=>'Delhi, India','img'=>'t1','text'=>'Hope Foundation changed my daughter\'s life by giving her access to quality education. We are forever grateful for their support and kindness.'],
           ['name'=>'Rajesh Kumar','loc'=>'Jaipur, India','img'=>'t2','text'=>'The medical camp organized in our village saved my father\'s life. The volunteers were caring, professional and truly dedicated to helping us.'],
           ['name'=>'Sunita Devi','loc'=>'Pune, India','img'=>'t3','text'=>'Thanks to the vocational training program, I now run my own tailoring business and support my entire family with dignity and pride.']],
        ];
        foreach ($testimonials as $slideIndex => $group):
        ?>
        <div class="carousel-item <?php echo $slideIndex === 0 ? 'active' : ''; ?>">
          <div class="row g-4">
            <?php foreach ($group as $t): ?>
            <div class="col-lg-4">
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
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ================= TEAM ================= -->
<section class="team-section bg-light-soft">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag">
                <i class="bi bi-people-fill"></i> Our Team
            </span>
            <h2 class="section-title">Meet The People Behind Our Mission</h2>
        </div>

        <div class="row g-4">
            <?php
            $team = [
                ['name'=>'BHARAT N','role'=>'Founder & CEO','img'=>'assets/images/team/10.jpg'],
                ['name'=>'RAVIKIRAN M','role'=>'Program Director','img'=>'assets/images/team/2.jpg'],
                ['name'=>'TARAK B','role'=>'Volunteer Coordinator','img'=>'assets/images/team/9.jpg'],
                ['name'=>'PRADEEP K','role'=>'Finance Manager','img'=>'assets/images/team/11.jpg'],
            ];

            foreach ($team as $m):
            ?>
                <div class="col-lg-3 col-md-6" data-aos="fade-up">
                    <div class="team-card">
                        <div class="img-wrap">
                            <img src="<?php echo $m['img']; ?>" alt="<?php echo htmlspecialchars($m['name']); ?>" class="img-fluid">

                            <div class="team-social">
                                <a href="#"><i class="bi bi-facebook"></i></a>
                                <a href="#"><i class="bi bi-twitter-x"></i></a>
                                <a href="#"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>

                        <div class="p-3 text-center">
                            <h5 class="mb-1"><?php echo $m['name']; ?></h5>
                            <p class="text-muted small mb-0"><?php echo $m['role']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= FAQ ================= -->
<section class="faq-section">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-5" data-aos="fade-right">
        <span class="section-tag"><i class="bi bi-question-circle-fill"></i> FAQ</span>
        <h2 class="section-title">Frequently Asked Questions</h2>
        <p class="section-sub">Find quick answers to the most common questions donors and volunteers ask us.</p>
        <img src="https://picsum.photos/seed/faqimage/550/400" class="rounded-xl mt-3" alt="FAQ">
      </div>
      <div class="col-lg-7" data-aos="fade-left">
        <div class="accordion" id="homeFaqAccordion">
          <?php
          $faqs = [
            ['q'=>'How can I donate to Hope Foundation?','a'=>'You can donate securely through our Donate page using your credit/debit card, bank transfer, or UPI. Every donation is tracked and receipted.'],
            ['q'=>'Is my donation tax-deductible?','a'=>'Yes, Hope Foundation is a registered non-profit and donations are eligible for tax deduction as per applicable local laws.'],
            ['q'=>'How can I become a volunteer?','a'=>'Simply visit our Volunteer page, fill out the application form, and our team will reach out to schedule an orientation.'],
            ['q'=>'How is my donation used?','a'=>'Funds are allocated transparently across education, healthcare, food distribution and community programs, with quarterly public reports.'],
          ];
          foreach ($faqs as $i => $f):
          ?>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button <?php echo $i !== 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq<?php echo $i; ?>">
                <?php echo $f['q']; ?>
              </button>
            </h2>
            <div id="homeFaq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" data-bs-parent="#homeFaqAccordion">
              <div class="accordion-body text-muted"><?php echo $f['a']; ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= LATEST BLOGS ================= -->
<section class="blog-section bg-light-soft">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag"><i class="bi bi-journal-richtext"></i> Our Blog</span>
      <h2 class="section-title">Latest News &amp; Stories</h2>
    </div>
    <div class="row g-4">
      <?php
      $homeBlogs = [
        ['title'=>'How Clean Water Projects Transform Rural Villages','img'=>'blog1','date'=>'Aug 12, 2026','author'=>'David Miller','excerpt'=>'Discover how our water purification units are reducing disease and improving daily life in remote villages.'],
        ['title'=>'5 Ways You Can Support Child Education Today','img'=>'blog2','date'=>'Aug 05, 2026','author'=>'Sarah Johnson','excerpt'=>'From book donations to online mentorship, here are simple ways anyone can support underprivileged children.'],
        ['title'=>'Behind the Scenes: Our Annual Medical Camp','img'=>'blog3','date'=>'Jul 28, 2026','author'=>'Michael Lee','excerpt'=>'A look at how volunteers and doctors came together to provide free healthcare to over 2,000 villagers.'],
      ];
      foreach ($homeBlogs as $b):
      ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="premium-card">
          <div class="card-img"><img src="https://picsum.photos/seed/<?php echo $b['img']; ?>/500/350" alt="<?php echo $b['title']; ?>"></div>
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
  </div>
</section>

<!-- ================= DONATION CTA ================= -->
<section class="donate-cta-section">
  <div class="container">
    <div class="donate-banner" data-aos="zoom-in">
      <span class="section-tag" style="background:rgba(255,255,255,.15); color:#fff;"><i class="bi bi-heart-fill"></i> Make A Difference Today</span>
      <h2 class="section-title text-white">Your Small Donation Can Bring Big Smiles</h2>
      <p class="mx-auto" style="max-width:600px; color:#e4ece7;">Every dollar you give goes directly towards education, healthcare, food and shelter for those who need it most.</p>
      <a href="donate.php" class="btn-accent mt-3">Donate Now <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
