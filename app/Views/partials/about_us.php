<section class="about-us-section" id="about-us">
  <div class="container">
    <div class="about-us-header">
      <h2 class="section-title about-us-title">
        <span><?= esc($overview['title'] ?? 'ESG 2026') ?></span>
      </h2>
    </div>

    <div class="about-us-grid">
      <div class="about-us-left">
        <div class="about-us-body">
          <?php if (!empty($overview['paragraphs']) && is_array($overview['paragraphs'])): ?>
            <?php foreach ($overview['paragraphs'] as $p): ?>
              <p><?= nl2br(esc(trim($p))) ?></p>
            <?php endforeach; ?>
          <?php elseif (!empty($overview['content'])): ?>
            <?php
              $contentParagraphs = array_filter(explode("\n\n", str_replace("\r\n", "\n", $overview['content'])));
              if (empty($contentParagraphs)) {
                  $contentParagraphs = [$overview['content']];
              }
            ?>
            <?php foreach ($contentParagraphs as $p): ?>
              <p><?= nl2br(esc(trim($p))) ?></p>
            <?php endforeach; ?>
          <?php else: ?>
            <p>
              Adopsi prinsip ESG kini menjadi faktor krusial untuk memperkuat daya saing bisnis sekaligus menarik minat investor. Mengamplifikasi inisiatif hijau di GreenLab, Investor Daily menghadirkan Apresiasi ESG sebagai penghargaan tertinggi bagi korporasi dengan komitmen keberlanjutan konkret.
            </p>
            <p>
              Penilaian dilakukan secara ketat melalui riset kualitatif dan kuantitatif oleh tim Datasatu.com bersama redaksi Investor Daily berbasis laporan keberlanjutan dan publikasi media. Kurasi ini mengukur kinerja nyata pada indikator Lingkungan, Sosial, dan Tata Kelola, mulai dari efisiensi energi dan inovasi hijau, kontribusi sosial, hingga transparansi serta penguatan SDM.
            </p>
          <?php endif; ?>
        </div>
      </div>

      <div class="about-us-right">
        <div class="about-us-img-wrap">
          <img src="<?= esg_url('assets/img/bsma.webp') ?>" alt="Investor Daily ESG 2026" class="about-us-img">
        </div>
      </div>
    </div>

    <?php /* Banner Statistik yang dibungkus about-stats.webp (Gambar 2) */ ?>
    <div class="about-stats-banner" id="aboutStatsRow">
      <div class="about-stats-inner">
        <div class="about-stats-kicker">Tema Utama</div>
        <h3 class="about-stats-heading">Bersama Membangun Keberlanjutan</h3>
        <div class="about-stats-hline" aria-hidden="true"></div>
        <div class="about-stats-sublabel">ESG Categories</div>
        <div class="about-stats-grid">
          <div class="about-stat-col">
            <div class="map-stat-number" data-target="8" data-prefix="">8</div>
            <div class="about-stat-label">CATEGORIES</div>
          </div>
          <div class="about-stats-vline" aria-hidden="true"></div>
          <div class="about-stat-col">
            <div class="map-stat-number" data-target="150" data-prefix="&plusmn;">&plusmn;150</div>
            <div class="about-stat-label">AUDIENCES</div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
