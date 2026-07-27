<?php
$page_title = 'Event Details';
$page_description = 'Details and registration for the Annual Charity Marathon event.';
$banner_img = "url('https://picsum.photos/seed/eventdetailbanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Annual Charity Marathon</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="events.php">Events</a></li>
        <li class="breadcrumb-item active">Event Details</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-8" data-aos="fade-up">
        <img src="https://picsum.photos/seed/eventdetailmain/900/500" class="rounded-xl mb-4" alt="Annual Charity Marathon">
        <h2 class="section-title">Run For A Cause: Annual Charity Marathon 2026</h2>
        <p class="text-muted">Join thousands of runners from across the city for our biggest fundraising event of the year. All proceeds from registration fees and sponsorships go directly towards our Child Education Program, helping thousands of children stay in school.</p>
        <p class="text-muted">The marathon includes a 21K half marathon, 10K run, and a 3K fun run suitable for families and children. Every participant receives a finisher medal, refreshments and an official event t-shirt.</p>

        <div class="row g-3 my-4">
          <div class="col-md-4">
            <div class="icon-box text-start h-100">
              <div class="icon-circle"><i class="bi bi-calendar3"></i></div>
              <h6 class="mb-1">Date</h6>
              <p class="text-muted small mb-0">September 12, 2026<br>6:00 AM Onwards</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="icon-box text-start h-100">
              <div class="icon-circle"><i class="bi bi-geo-alt-fill"></i></div>
              <h6 class="mb-1">Location</h6>
              <p class="text-muted small mb-0">Central Park,<br>New Delhi, India</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="icon-box text-start h-100">
              <div class="icon-circle"><i class="bi bi-ticket-perforated-fill"></i></div>
              <h6 class="mb-1">Entry Fee</h6>
              <p class="text-muted small mb-0">₹15 - ₹35<br>(All Categories)</p>
            </div>
          </div>
        </div>

        <h4>Event Schedule</h4>
        <ul class="about-list list-unstyled">
          <li><i class="bi bi-check-circle-fill"></i> 6:00 AM - Registration & Bib Collection</li>
          <li><i class="bi bi-check-circle-fill"></i> 6:45 AM - Warm-up Session</li>
          <li><i class="bi bi-check-circle-fill"></i> 7:00 AM - Half Marathon (21K) Flag-off</li>
          <li><i class="bi bi-check-circle-fill"></i> 7:30 AM - 10K Run Flag-off</li>
          <li><i class="bi bi-check-circle-fill"></i> 8:00 AM - Family Fun Run (3K) Flag-off</li>
          <li><i class="bi bi-check-circle-fill"></i> 10:30 AM - Prize Distribution Ceremony</li>
        </ul>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="blog-sidebar-widget">
          <h5 class="mb-3">Register For This Event</h5>
          <form onsubmit="return false;">
            <div class="mb-3"><input type="text" class="form-control" placeholder="Full Name" required></div>
            <div class="mb-3"><input type="email" class="form-control" placeholder="Email Address" required></div>
            <div class="mb-3"><input type="tel" class="form-control" placeholder="Phone Number" required></div>
            <div class="mb-3">
              <select class="form-select" required>
                <option value="">Select Race Category</option>
                <option>Half Marathon (21K)</option>
                <option>10K Run</option>
                <option>Family Fun Run (3K)</option>
              </select>
            </div>
            <button type="submit" class="btn-premium w-100 justify-content-center">Register Now</button>
          </form>
        </div>

        <div class="blog-sidebar-widget">
          <h5 class="mb-3">Organized By</h5>
          <div class="d-flex align-items-center gap-3">
            <img src="https://picsum.photos/seed/team2/100/100" class="rounded-circle" style="width:60px;height:60px;object-fit:cover;" alt="Organizer">
            <div><h6 class="mb-0">Sarah Johnson</h6><small class="text-muted">Program Director</small></div>
          </div>
        </div>

        <div class="blog-sidebar-widget">
          <h5 class="mb-3">Location Map</h5>
          <div class="map-placeholder rounded-xl" style="height:220px;">
            <i class="bi bi-geo-alt-fill"></i>
            <p class="mb-0 small">Google Map Placeholder<br>Central Park, New Delhi</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
