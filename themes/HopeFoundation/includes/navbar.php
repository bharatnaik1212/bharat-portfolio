<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg main-navbar sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-heart-fill brand-icon"></i> <?php echo SITE_NAME; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link <?php echo nav_active('index.php'); ?>" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?php echo nav_active('about.php'); ?>" href="about.php">About</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Programs</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="causes.php">Causes</a></li>
                        <li><a class="dropdown-item" href="cause-details.php">Cause Details</a></li>
                        <li><a class="dropdown-item" href="campaigns.php">Campaigns</a></li>
                        <li><a class="dropdown-item" href="volunteers.php">Volunteer</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Media</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="gallery.php">Gallery</a></li>
                        <li><a class="dropdown-item" href="events.php">Events</a></li>
                        <li><a class="dropdown-item" href="event-details.php">Event Details</a></li>
                        <li><a class="dropdown-item" href="blog.php">Blog</a></li>
                        <li><a class="dropdown-item" href="blog-details.php">Blog Details</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link <?php echo nav_active('team.php'); ?>" href="team.php">Team</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Pages</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="testimonials.php">Testimonials</a></li>
                        <li><a class="dropdown-item" href="faq.php">FAQ</a></li>
                        <li><a class="dropdown-item" href="privacy-policy.php">Privacy Policy</a></li>
                        <li><a class="dropdown-item" href="terms.php">Terms &amp; Conditions</a></li>
                        <li><a class="dropdown-item" href="404.php">404 Page</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link <?php echo nav_active('contact.php'); ?>" href="contact.php">Contact</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <a href="volunteers.php" class="btn btn-outline-nav">Become a Volunteer</a>
                <a href="donate.php" class="btn btn-donate-nav">Donate Now</a>
            </div>
        </div>
    </div>
</nav>
