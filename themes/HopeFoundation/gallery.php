<?php
$page_title = 'Gallery';
$page_description = 'Photo gallery of Hope Foundation events, programs and volunteers in action.';
$banner_img = "url('https://picsum.photos/seed/gallerybanner/1600/500')";
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-banner" style="--banner-img:<?php echo $banner_img; ?>;">
  <div class="container">
    <h1>Our Gallery</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Gallery</li>
      </ol>
    </nav>
  </div>
</div>

<section>
  <div class="container">
    <div class="text-center gallery-filters" data-aos="fade-up">
      <button class="active" data-filter="all">All</button>
      <button data-filter="education">Education</button>
      <button data-filter="health">Health Camps</button>
      <button data-filter="food">Food Drives</button>
      <button data-filter="events">Events</button>
      <button data-filter="volunteers">Volunteers</button>
    </div>

    <div class="row g-3">
      <?php
      $galleryImages = [
        ['seed'=>'g-edu1','cat'=>'education'], ['seed'=>'g-health1','cat'=>'health'],
        ['seed'=>'g-food1','cat'=>'food'], ['seed'=>'g-event1','cat'=>'events'],
        ['seed'=>'g-vol1','cat'=>'volunteers'], ['seed'=>'g-edu2','cat'=>'education'],
        ['seed'=>'g-health2','cat'=>'health'], ['seed'=>'g-food2','cat'=>'food'],
        ['seed'=>'g-event2','cat'=>'events'], ['seed'=>'g-vol2','cat'=>'volunteers'],
        ['seed'=>'g-edu3','cat'=>'education'], ['seed'=>'g-health3','cat'=>'health'],
        ['seed'=>'g-food3','cat'=>'food'], ['seed'=>'g-event3','cat'=>'events'],
        ['seed'=>'g-vol3','cat'=>'volunteers'], ['seed'=>'g-edu4','cat'=>'education'],
      ];
      foreach ($galleryImages as $g):
      ?>
      <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in">
        <div class="gallery-item" data-category="<?php echo $g['cat']; ?>">
          <img src="https://picsum.photos/seed/<?php echo $g['seed']; ?>/450/450" alt="Gallery <?php echo ucfirst($g['cat']); ?>">
          <div class="gallery-overlay"><i class="bi bi-zoom-in"></i></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Lightbox Modal -->
<div class="modal fade" id="lightboxModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-transparent border-0">
      <button type="button" class="btn-close btn-close-white ms-auto mb-2" data-bs-dismiss="modal"></button>
      <img id="lightboxImage" src="" class="rounded-xl w-100" alt="Preview">
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
