<?php
  // Alternating checkerboard pattern using Overview palette (Green & Blue/Cyan)
  $categories = [
      ['title' => 'Environment & Sustainability Excellence', 'variant' => 'esg-cat-green'],
      ['title' => 'Appreciation for Eco-Innovation',   'variant' => 'esg-cat-blue'],
      ['title' => 'Social & Circular Economy Excellence',   'variant' => 'esg-cat-blue'],
      ['title' => 'Initiative in Community Empowerment',              'variant' => 'esg-cat-green'],
      ['title' => 'Initiative in Social Innovation',       'variant' => 'esg-cat-green'],
      ['title' => 'Governance & Transparency Excellence',           'variant' => 'esg-cat-blue'],
      ['title' => 'Certified Excellence in Governance',        'variant' => 'esg-cat-blue'],
      ['title' => 'Excellence in Governance Training',         'variant' => 'esg-cat-green'],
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
