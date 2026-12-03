<?php
  $newsItems = array_slice($relatedNewsInvestor ?? [], 0, 4);
  if (empty($newsItems)) {
      return;
  }
  $newsMoreUrl = 'https://investor.id/tag/esg';
?>
<section class="esg-news-section" id="news">
  <div class="container">
    <div class="esg-news-header">
      <h2 class="section-title esg-news-title">
        <span>News</span>
      </h2>
      <a href="<?= esc($newsMoreUrl) ?>" target="_blank" rel="noopener noreferrer" class="esg-news-more-btn">
        <span>Selengkapnya</span>
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
      </a>
    </div>

    <div class="esg-news-grid">
      <?php foreach ($newsItems as $item):
        $rawImg = $item['image'] ?? '';
        $imgSrc = preg_match('#^https?://#i', $rawImg) ? $rawImg : esg_url('assets/img/' . ($rawImg ?: 'image1.webp'));
        $targetUrl = $item['url'] ?? $newsMoreUrl;
        $cardTitle = $item['title'] ?? '';
      ?>
        <a href="<?= esc($targetUrl) ?>" target="_blank" rel="noopener noreferrer" class="esg-news-card" title="<?= esc($cardTitle) ?>">
          <img src="<?= esc($imgSrc) ?>" alt="<?= esc($cardTitle) ?>" class="esg-news-card-img" loading="lazy">
          <div class="esg-news-card-overlay" aria-hidden="true"></div>
          <div class="esg-news-card-content">
            <h4 class="esg-news-card-title"><?= esc($cardTitle) ?></h4>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

