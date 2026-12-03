<?php
  // Alternating checkerboard pattern using Overview palette (Green & Blue/Cyan)
  $categories = [
      ['title' => 'ENVIROMENT & SUSTAINABILITY', 'variant' => 'esg-cat-green'],
      ['title' => 'SOCIAL & CIRCULAR ECONOMY',   'variant' => 'esg-cat-blue'],
      ['title' => 'GOVERNANCE & TRANSPARANCY',   'variant' => 'esg-cat-blue'],
      ['title' => 'ECO-INNOVATION',              'variant' => 'esg-cat-green'],
      ['title' => 'COMMUNITY EMPOWERMENT',       'variant' => 'esg-cat-green'],
      ['title' => 'SOCIAL INNOVATION',           'variant' => 'esg-cat-blue'],
      ['title' => 'CERTIFIED GOVERNANCE',        'variant' => 'esg-cat-blue'],
      ['title' => 'GOVERNANCE TRAINING',         'variant' => 'esg-cat-green'],
  ];
?>
<section class="categories-section" id="categories">
  <div class="container">
    <div class="categories-header">
      <h2 class="section-title categories-title">
        <span>Categories</span>
      </h2>
    </div>

    <div class="esg-categories-2x4">
      <?php foreach ($categories as $cat): ?>
        <div class="category-card esg-category-simple-card <?= esc($cat['variant']) ?>">
          <h4 class="card-title"><?= esc($cat['title']) ?></h4>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
