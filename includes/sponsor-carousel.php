<?php
// Independent, paginated sponsor carousel; original logo artwork is retained.
$group = $sponsorGroup === 'first-friday' ? 'first-friday' : 'all';
$sponsors = json_decode(file_get_contents(__DIR__.'/carousel-sponsors-'.$group.'.json'), true);
$heading = 'Thank You to our Sponsors!';
?>
<section class="sponsor-gallery" data-sponsor-gallery aria-label="<?=e($heading)?>">
  <h2><?=e($heading)?></h2>
  <div class="sponsor-viewport">
    <div class="sponsor-items" id="sponsor-items-<?=e($group.(!empty($pbSponsorId)?'-'.$pbSponsorId:''))?>">
      <?php foreach($sponsors as $sponsor): ?>
        <a class="sponsor-item" href="<?=e(url('our-sponsors.php'))?>"><img src="<?=e(asset_url('assets/images/'.$sponsor['image']))?>" alt="<?=e($sponsor['title'])?>" loading="lazy" width="969" height="1400"></a>
      <?php endforeach; ?>
    </div>
    <div class="sponsor-arrows" hidden>
      <button type="button" data-sponsor-prev aria-label="Previous sponsors" aria-controls="sponsor-items-<?=e($group.(!empty($pbSponsorId)?'-'.$pbSponsorId:''))?>">←</button>
      <button type="button" data-sponsor-next aria-label="Next sponsors" aria-controls="sponsor-items-<?=e($group.(!empty($pbSponsorId)?'-'.$pbSponsorId:''))?>">→</button>
    </div>
  </div>
  <div class="sponsor-dots" aria-label="Sponsor pages" hidden></div>
  <span class="sponsor-status" aria-live="polite"></span>
</section>
