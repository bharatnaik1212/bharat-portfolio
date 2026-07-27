<?php
$page_title = 'FAQ';
$page_description = 'Frequently asked questions about donating, volunteering and our programs.';
$banner_img = "url('https://picsum.photos/seed/faqbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Frequently Asked Questions</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">FAQ</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">

        <h4 class="mb-3"><i class="bi bi-heart-fill text-primary-c"></i> About Donations</h4>
        <div class="accordion mb-5" id="faqDonations">
          <?php
          $donationFaqs = [
            ['q'=>'How can I donate to Hope Foundation?','a'=>'You can donate securely through our Donate page using credit/debit cards, bank transfer, or UPI. You can also set up a recurring monthly donation.'],
            ['q'=>'Is my donation tax-deductible?','a'=>'Yes, Hope Foundation is a registered non-profit organization, and donations are eligible for tax deductions as per applicable local tax laws.'],
            ['q'=>'Can I donate in memory or honor of someone?','a'=>'Absolutely. During checkout on the Donate page, you can dedicate your donation and we\'ll send a notification card to your chosen recipient.'],
            ['q'=>'What payment methods do you accept?','a'=>'We accept all major credit/debit cards, net banking, UPI, and international wire transfers for donors outside India.'],
          ];
          foreach ($donationFaqs as $i => $f):
          ?>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button <?php echo $i !== 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#donFaq<?php echo $i; ?>"><?php echo $f['q']; ?></button>
            </h2>
            <div id="donFaq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" data-bs-parent="#faqDonations">
              <div class="accordion-body text-muted"><?php echo $f['a']; ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <h4 class="mb-3"><i class="bi bi-people-fill text-primary-c"></i> About Volunteering</h4>
        <div class="accordion mb-5" id="faqVolunteer">
          <?php
          $volFaqs = [
            ['q'=>'How can I become a volunteer?','a'=>'Visit our Volunteer page, fill out the application form, and our coordinator will contact you within 3 business days to schedule an orientation.'],
            ['q'=>'Is there a minimum time commitment?','a'=>'We ask for a minimum commitment of 4 hours per month, though many volunteers contribute much more depending on the program.'],
            ['q'=>'Do I need prior experience to volunteer?','a'=>'No prior experience is required for most programs. We provide full training and orientation before you begin any assignment.'],
          ];
          foreach ($volFaqs as $i => $f):
          ?>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button <?php echo $i !== 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#volFaq<?php echo $i; ?>"><?php echo $f['q']; ?></button>
            </h2>
            <div id="volFaq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" data-bs-parent="#faqVolunteer">
              <div class="accordion-body text-muted"><?php echo $f['a']; ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <h4 class="mb-3"><i class="bi bi-shield-check text-primary-c"></i> About Our Organization</h4>
        <div class="accordion" id="faqOrg">
          <?php
          $orgFaqs = [
            ['q'=>'Is Hope Foundation a registered NGO?','a'=>'Yes, we are a fully registered non-profit organization, audited annually with all financial reports published publicly.'],
            ['q'=>'How is my donation used?','a'=>'Funds are allocated transparently across education, healthcare, food distribution and community development, with quarterly public impact reports.'],
            ['q'=>'Which countries do you operate in?','a'=>'We currently run active programs across 14 countries through direct operations and trusted local partner organizations.'],
          ];
          foreach ($orgFaqs as $i => $f):
          ?>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button <?php echo $i !== 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#orgFaq<?php echo $i; ?>"><?php echo $f['q']; ?></button>
            </h2>
            <div id="orgFaq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" data-bs-parent="#faqOrg">
              <div class="accordion-body text-muted"><?php echo $f['a']; ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
          <p class="text-muted">Still have questions?</p>
          <a href="contact.php" class="btn-premium">Contact Us <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
