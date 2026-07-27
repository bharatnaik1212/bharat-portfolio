# Hope Foundation - NGO Website (HTML / CSS / Bootstrap 5 / JS / PHP)

A fully responsive, premium NGO/Charity website built with plain PHP (no framework), Bootstrap 5, vanilla JavaScript, and AOS animations. Ready to run on any local server (XAMPP, WAMP, Laragon, MAMP).

## 🚀 Getting Started (Localhost)

1. Copy the `HopeFoundation` folder into your server's web root:
   - XAMPP: `C:/xampp/htdocs/HopeFoundation`
   - WAMP: `C:/wamp64/www/HopeFoundation`
   - Laragon: `C:/laragon/www/HopeFoundation`
2. Start Apache (and MySQL if needed later).
3. Open your browser and visit: `http://localhost/HopeFoundation/index.php`

No database is required for this version — all content is static/dummy data rendered via PHP arrays and includes.

## 📁 Folder Structure

```
HopeFoundation/
├── index.php              Homepage (hero slider, about, stats, causes, campaigns, etc.)
├── about.php               About Us page
├── causes.php               All causes grid
├── cause-details.php        Single cause detail page
├── campaigns.php             Campaigns grid
├── gallery.php                Filterable gallery + lightbox
├── events.php                 Upcoming & past events
├── event-details.php          Single event detail + registration UI
├── volunteers.php              Volunteer benefits + application form
├── team.php                     Full team grid
├── testimonials.php              All testimonials
├── faq.php                        FAQ accordion
├── blog.php                        Blog grid + sidebar
├── blog-details.php                 Single blog post
├── donate.php                        Donation UI (no live payment gateway)
├── contact.php                        Contact form (AJAX → includes/contact-mail.php)
├── privacy-policy.php
├── terms.php
├── 404.php
├── includes/
│   ├── header.php        <head>, preloader, top bar, navbar include
│   ├── navbar.php         Sticky responsive navigation
│   ├── footer.php          Footer, newsletter, back-to-top, scripts
│   ├── config.php           Site-wide constants (name, address, phone, social links)
│   └── contact-mail.php      Contact form backend (PHPMailer-ready, not yet installed)
└── assets/
    ├── css/style.css       All custom styling
    ├── js/script.js         Preloader, counters, gallery filter, lightbox, AJAX form, etc.
    ├── images/, icons/, fonts/   (empty — using picsum.photos / placehold.co dummy images + CDN fonts)
```

## ✉️ Setting Up PHPMailer (Contact Form)

The contact form already POSTs to `includes/contact-mail.php` via JavaScript `fetch()`. To activate real email sending:

1. Install Composer if you don't have it: https://getcomposer.org
2. From the project root, run:
   ```
   composer require phpmailer/phpmailer
   ```
3. Open `includes/contact-mail.php` and uncomment the **"PHPMailer SENDING BLOCK"** section.
4. Fill in your SMTP host, username, password and port.
5. Remove/replace the temporary success response block below it.

## 🎨 Customization

- **Branding & contact info:** edit `includes/config.php`.
- **Colors:** edit the CSS variables at the top of `assets/css/style.css` (`:root { --clr-primary, --clr-secondary, --clr-accent ... }`).
- **Images:** all images currently use `https://picsum.photos/seed/...` placeholders. Replace `src` attributes with your own images inside `assets/images/`.
- **Navigation:** edit `includes/navbar.php`.

## 🧩 Tech Used

- HTML5, CSS3, Bootstrap 5 (via CDN)
- Bootstrap Icons (via CDN)
- AOS - Animate On Scroll (via CDN)
- Vanilla JavaScript (`assets/js/script.js`)
- PHP 8+ (page includes, no framework, no database)

## 📌 Notes

- Bootstrap, Bootstrap Icons, Google Fonts and AOS are loaded via CDN links in `includes/header.php` / `includes/footer.php` for simplicity. For a fully offline setup, download these libraries into `assets/css` and `assets/js` and update the `<link>`/`<script>` paths.
- The Donate page is **UI only** — no payment gateway (Stripe/PayPal/Razorpay) is integrated. Wire it up separately when ready.
- All dummy images are served from `https://picsum.photos` using unique `seed` values so every section shows different images.

---
&copy; 2026 Hope Foundation. Built for demonstration/template purposes.
Designed & Developed by **Bharat Naik**.
