<?php
$pageTitle = 'Gallery | Chisomo Reuben Nkhata';
$pageDesc  = 'Photos from events, media work, construction projects and community activities by Chisomo Reuben Nkhata.';
$current   = 'gallery';
$cats = ['events'=>'MC and Events','media'=>'Media','engineering'=>'Engineering','community'=>'Community'];
$items = [];
try {
    $items = db()->query("SELECT category, caption, image_path FROM gallery_items WHERE is_active = 1 ORDER BY sort_order, id")->fetchAll();
} catch (Throwable $e) {
    error_log('Gallery DB error: ' . $e->getMessage());
}
$extraScript = <<<'JS'
<script>
(function(){
  var btns=document.querySelectorAll('.filters button');
  var tiles=document.querySelectorAll('.tile');
  btns.forEach(function(b){
    b.addEventListener('click',function(){
      var f=b.getAttribute('data-filter');
      btns.forEach(function(x){x.setAttribute('aria-pressed',x===b);});
      tiles.forEach(function(t){t.hidden=(f!=='all'&&t.getAttribute('data-cat')!==f);});
    });
  });
})();
</script>
JS;
require __DIR__ . '/includes/header.php';
?>

<main id="main">

  <section class="page-head">
    <div class="wrap">
      <p class="crumbs"><a href="index.php">Home</a> / Gallery</p>
      <h1>Gallery</h1>
      <p class="lead">A look at the stage, the studio, the building site and the community.</p>
    </div>
  </section>

  <section class="section">
    <div class="wrap">
      <div class="filters" role="group" aria-label="Filter photos">
        <button type="button" data-filter="all" aria-pressed="true">All</button>
        <?php foreach ($cats as $key => $label): ?>
        <button type="button" data-filter="<?= h($key) ?>" aria-pressed="false"><?= h($label) ?></button>
        <?php endforeach; ?>
      </div>
      <div class="gallery">
        <?php if (!$items): ?><p>No photos yet. Please check back soon.</p><?php endif; ?>
        <?php foreach ($items as $it): ?>
        <figure class="tile" data-cat="<?= h($it['category']) ?>">
          <?php if ($it['image_path']): ?>
            <img src="<?= h($it['image_path']) ?>" alt="<?= h($it['caption']) ?>" loading="lazy">
          <?php else: ?>
            <div class="ph" role="img" aria-label="Photo placeholder: <?= h($it['caption']) ?>">Photo</div>
          <?php endif; ?>
          <figcaption><?= h($it['caption']) ?></figcaption>
        </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cta-band">
    <div class="wrap">
      <h2>Want to work together?</h2>
      <p>Tell Chisomo about your event or project.</p>
      <a class="btn btn-light" href="https://wa.me/265881189504?text=Hello%20Chisomo%2C%20I%20saw%20your%20gallery%20and%20would%20like%20to%20get%20in%20touch.">Message on WhatsApp</a>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
