<?php
$page_title = 'Donate Now';
$page_description = 'Make a secure donation to Hope Foundation and help change lives.';
$banner_img = "url('https://picsum.photos/seed/donatebanner2/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Donate Now</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Donate</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="row gy-5">

      <!-- Donation Form -->
      <div class="col-lg-7" data-aos="fade-up">
        <div class="blog-sidebar-widget p-4">
          <ul class="nav nav-pills donate-tabs mb-4" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#onceTab" type="button">One-Time</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#monthlyTab" type="button">Monthly</button></li>
          </ul>

          <div class="tab-content">
            <div class="tab-pane fade show active" id="onceTab">
              <h5 class="mb-3">Choose An Amount</h5>
              <div class="row g-3 mb-4">
                <div class="col-4"><button class="donate-amount-btn active" data-amount="25">₹25</button></div>
                <div class="col-4"><button class="donate-amount-btn" data-amount="50">₹50</button></div>
                <div class="col-4"><button class="donate-amount-btn" data-amount="100">₹100</button></div>
                <div class="col-4"><button class="donate-amount-btn" data-amount="250">₹250</button></div>
                <div class="col-4"><button class="donate-amount-btn" data-amount="500">₹500</button></div>
                <div class="col-4"><button class="donate-amount-btn" data-amount="1000">₹1000</button></div>
              </div>
              <div class="mb-4">
                <label class="fw-semibold mb-2">Or Enter Custom Amount</label>
                <div class="input-group">
                  <span class="input-group-text">₹</span>
                  <input type="number" id="customAmount" class="form-control" value="25" min="1">
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="monthlyTab">
              <h5 class="mb-3">Choose A Monthly Amount</h5>
              <div class="row g-3 mb-4">
                <div class="col-4"><button class="donate-amount-btn active" data-amount="10">₹10/mo</button></div>
                <div class="col-4"><button class="donate-amount-btn" data-amount="25">₹25/mo</button></div>
                <div class="col-4"><button class="donate-amount-btn" data-amount="50">₹50/mo</button></div>
              </div>
              <p class="text-muted small">Monthly donors receive quarterly impact reports and exclusive updates from the field.</p>
            </div>
          </div>

          <h5 class="mb-3 mt-4">Select A Cause (Optional)</h5>
          <select class="form-select mb-4">
            <option>General Fund - Where Needed Most</option>
            <option>Child Education Program</option>
            <option>Women Empowerment Drive</option>
            <option>Food Distribution Program</option>
            <option>Medical Camps & Healthcare</option>
            <option>Clean Water Project</option>
          </select>

          <h5 class="mb-3">Your Information</h5>
          <div class="row g-3 mb-4">
            <div class="col-md-6"><input type="text" class="form-control" placeholder="Full Name" required></div>
            <div class="col-md-6"><input type="email" class="form-control" placeholder="Email Address" required></div>
            <div class="col-md-6"><input type="tel" class="form-control" placeholder="Phone Number"></div>
            <div class="col-md-6"><input type="text" class="form-control" placeholder="Country"></div>
          </div>

          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="anonDonate">
            <label class="form-check-label" for="anonDonate">Make this donation anonymous</label>
          </div>

          <button class="btn-premium w-100 justify-content-center" onclick="alert('This is a UI demo only. Payment gateway integration is not included.');">
            <i class="bi bi-heart-fill"></i> Complete Donation
          </button>

          <div class="secure-badge justify-content-center mt-4">
            <i class="bi bi-shield-lock-fill"></i> 100% Secure & Encrypted Donation
          </div>
        </div>
      </div>

      <!-- Info sidebar -->
      <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
        <img src="https://picsum.photos/seed/donateinfo/650/380" class="rounded-xl mb-4" alt="Donate Info">
        <span class="section-tag"><i class="bi bi-info-circle-fill"></i> Donation Information</span>
        <h3 class="mb-3">Where Your Money Goes</h3>
        <ul class="about-list list-unstyled mb-4">
          <li><i class="bi bi-check-circle-fill"></i> 85% directly funds field programs and beneficiaries.</li>
          <li><i class="bi bi-check-circle-fill"></i> 10% supports operational and administrative costs.</li>
          <li><i class="bi bi-check-circle-fill"></i> 5% is reinvested into future program development.</li>
        </ul>

        <div class="row g-3 mb-4">
          <div class="col-6">
            <div class="icon-box text-start">
              <div class="icon-circle"><i class="bi bi-receipt"></i></div>
              <h6 class="mb-1">Tax Deductible</h6>
              <p class="text-muted small mb-0">Receive an official receipt for tax purposes.</p>
            </div>
          </div>
          <div class="col-6">
            <div class="icon-box text-start">
              <div class="icon-circle"><i class="bi bi-graph-up"></i></div>
              <h6 class="mb-1">Impact Reports</h6>
              <p class="text-muted small mb-0">Quarterly updates on how funds are used.</p>
            </div>
          </div>
        </div>

        <div class="blog-sidebar-widget mb-0">
          <h6 class="mb-2"><i class="bi bi-shield-check text-primary-c"></i> Secure Donation Guarantee</h6>
          <p class="text-muted small mb-0">All transactions are protected with bank-level encryption. This is a UI demonstration only - no live payment gateway is connected. Payment processing (e.g. Stripe/PayPal) can be integrated separately.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
