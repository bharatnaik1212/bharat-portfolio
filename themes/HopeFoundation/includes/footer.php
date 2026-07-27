<!-- ================= FOOTER ================= -->
<footer class="site-footer">
    <div class="footer-newsletter">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-lg-6">
                    <h4><i class="bi bi-envelope-heart-fill"></i> Subscribe to Our Newsletter</h4>
                    <p class="mb-0">Get the latest updates on our causes, campaigns and success stories.</p>
                </div>
                <div class="col-lg-6">
                    <form class="newsletter-form d-flex" onsubmit="return false;">
                        <input type="email" class="form-control" placeholder="Enter your email address" required>
                        <button type="submit" class="btn btn-newsletter">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-main">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-brand"><i class="bi bi-heart-fill"></i> <?php echo SITE_NAME; ?></h5>
                    <p>We are a non-profit organization dedicated to empowering underprivileged children, women and communities through education, healthcare and sustainable development programs since 2008.</p>
                    <div class="footer-social">
                        <a href="<?php echo SOCIAL_FACEBOOK; ?>"><i class="bi bi-facebook"></i></a>
                        <a href="<?php echo SOCIAL_TWITTER; ?>"><i class="bi bi-twitter-x"></i></a>
                        <a href="<?php echo SOCIAL_INSTAGRAM; ?>"><i class="bi bi-instagram"></i></a>
                        <a href="<?php echo SOCIAL_LINKEDIN; ?>"><i class="bi bi-linkedin"></i></a>
                        <a href="<?php echo SOCIAL_YOUTUBE; ?>"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="about.php"><i class="bi bi-chevron-right"></i> About Us</a></li>
                        <li><a href="causes.php"><i class="bi bi-chevron-right"></i> Our Causes</a></li>
                        <li><a href="events.php"><i class="bi bi-chevron-right"></i> Events</a></li>
                        <li><a href="gallery.php"><i class="bi bi-chevron-right"></i> Gallery</a></li>
                        <li><a href="blog.php"><i class="bi bi-chevron-right"></i> Blog</a></li>
                        <li><a href="contact.php"><i class="bi bi-chevron-right"></i> Contact Us</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Our Programs</h5>
                    <ul class="footer-links">
                        <li><a href="cause-details.php"><i class="bi bi-chevron-right"></i> Child Education</a></li>
                        <li><a href="cause-details.php"><i class="bi bi-chevron-right"></i> Women Empowerment</a></li>
                        <li><a href="cause-details.php"><i class="bi bi-chevron-right"></i> Food Distribution</a></li>
                        <li><a href="cause-details.php"><i class="bi bi-chevron-right"></i> Medical Camps</a></li>
                        <li><a href="cause-details.php"><i class="bi bi-chevron-right"></i> Clean Water Projects</a></li>
                        <li><a href="cause-details.php"><i class="bi bi-chevron-right"></i> Tree Plantation</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Contact Details</h5>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt-fill"></i> <?php echo SITE_ADDRESS; ?></li>
                        <li><i class="bi bi-telephone-fill"></i> <?php echo SITE_PHONE; ?></li>
                        <li><i class="bi bi-envelope-fill"></i> <?php echo SITE_EMAIL; ?></li>
                        <li><i class="bi bi-clock-fill"></i> <?php echo SITE_HOURS; ?></li>
                    </ul>
                    <a href="donate.php" class="btn btn-donate-nav mt-2">Donate Now</a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All Rights Reserved.</p>
            <p class="mb-0">Designed &amp; Developed by <?php echo SITE_AUTHOR; ?></p>
        </div>
    </div>
</footer>

<!-- Back to top -->
<button id="backToTop" title="Back to Top"><i class="bi bi-arrow-up"></i></button>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
<!-- Custom JS -->
<script src="assets/js/script.js"></script>

</body>
</html>
