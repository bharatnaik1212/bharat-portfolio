/* ==========================================================================
   HOPE FOUNDATION - CUSTOM JAVASCRIPT
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {

  /* ---------- AOS Init ---------- */
  if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 800, once: true, offset: 80 });
  }

  /* ---------- Preloader ---------- */
  const preloader = document.getElementById('preloader');
  window.addEventListener('load', function () {
    if (preloader) {
      setTimeout(() => preloader.classList.add('loaded'), 300);
    }
  });
  // Fallback in case load event already fired
  setTimeout(() => { if (preloader) preloader.classList.add('loaded'); }, 2500);

  /* ---------- Sticky Navbar Shrink ---------- */
  const navbar = document.getElementById('mainNavbar');
  function handleScrollNav() {
    if (!navbar) return;
    if (window.scrollY > 60) navbar.classList.add('scrolled');
    else navbar.classList.remove('scrolled');
  }
  window.addEventListener('scroll', handleScrollNav);
  handleScrollNav();

  /* ---------- Back To Top ---------- */
  const backToTop = document.getElementById('backToTop');
  window.addEventListener('scroll', function () {
    if (!backToTop) return;
    if (window.scrollY > 400) backToTop.classList.add('show');
    else backToTop.classList.remove('show');
  });
  if (backToTop) {
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ---------- Smooth Scroll for anchor links ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href');
      if (targetId.length > 1) {
        const target = document.querySelector(targetId);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth' });
        }
      }
    });
  });

  /* ---------- Animated Counters ---------- */
  const counters = document.querySelectorAll('.counter-num');
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.4 });
  counters.forEach(c => counterObserver.observe(c));

  function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-count'), 10) || 0;
    const duration = 1600;
    const startTime = performance.now();
    function step(currentTime) {
      const progress = Math.min((currentTime - startTime) / duration, 1);
      el.textContent = Math.floor(progress * target).toLocaleString();
      if (progress < 1) requestAnimationFrame(step);
      else el.textContent = target.toLocaleString() + (el.getAttribute('data-suffix') || '');
    }
    requestAnimationFrame(step);
  }

  /* ---------- Gallery Filter ---------- */
  const filterButtons = document.querySelectorAll('.gallery-filters button');
  const galleryItems = document.querySelectorAll('.gallery-item');
  filterButtons.forEach(btn => {
    btn.addEventListener('click', function () {
      filterButtons.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const filter = this.getAttribute('data-filter');
      galleryItems.forEach(item => {
        if (filter === 'all' || item.getAttribute('data-category') === filter) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });

  /* ---------- Simple Lightbox for Gallery ---------- */
  const lightboxModalEl = document.getElementById('lightboxModal');
  if (lightboxModalEl) {
    const lightboxImg = document.getElementById('lightboxImage');
    document.querySelectorAll('.gallery-item img').forEach(img => {
      img.addEventListener('click', function () {
        lightboxImg.src = this.src;
        const modal = new bootstrap.Modal(lightboxModalEl);
        modal.show();
      });
    });
  }

  /* ---------- Donate: Suggested Amount Buttons ---------- */
  const amountButtons = document.querySelectorAll('.donate-amount-btn');
  const customAmountInput = document.getElementById('customAmount');
  amountButtons.forEach(btn => {
    btn.addEventListener('click', function () {
      amountButtons.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      if (customAmountInput) customAmountInput.value = this.getAttribute('data-amount');
    });
  });

  /* ---------- Contact Form (AJAX to includes/contact-mail.php) ---------- */
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const alertBox = document.getElementById('formAlert');
      const submitBtn = document.getElementById('contactSubmitBtn');
      const originalText = submitBtn.innerHTML;

      submitBtn.disabled = true;
      submitBtn.innerHTML = 'Sending...';

      const formData = new FormData(contactForm);

      fetch('includes/contact-mail.php', {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
          alertBox.classList.add(data.status === 'success' ? 'alert-success' : 'alert-danger');
          alertBox.textContent = data.message;
          if (data.status === 'success') contactForm.reset();
        })
        .catch(() => {
          alertBox.classList.remove('d-none', 'alert-success');
          alertBox.classList.add('alert-danger');
          alertBox.textContent = 'Unable to send message right now. Please try again later.';
        })
        .finally(() => {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
        });
    });
  }

  /* ---------- Newsletter form fake submit ---------- */
  document.querySelectorAll('.newsletter-form').forEach(form => {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const input = this.querySelector('input[type="email"]');
      if (input && input.value) {
        alert('Thank you for subscribing with ' + input.value + '!');
        input.value = '';
      }
    });
  });

});
