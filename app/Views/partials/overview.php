<section class="overview-section" id="overview">
  <div class="container">
    <div class="overview-grid">
      <div class="overview-left">
        <h2 class="section-title overview-title">
          <span class="overview-title-green">We Should Care About The Planet & The People</span>
          <!-- <span class="overview-title-green">We Should Care About</span> <span style="color: #0094D1">The Planet & The People</span> -->
        </h2>
        <div class="overview-body">
          <?php
            $introText = !empty($overview['intro'])
              ? $overview['intro']
              : (!empty($overview['intro_text'])
                  ? $overview['intro_text']
                  : 'Penerapan Environmental, Social and Governance (ESG) menjadi standar bagaimana suatu perusahaan mengelola bisnis dengan bertanggung jawab melalui aksi nyata yang memberikan dampak positif bagi lingkungan atau bumi dan masyarakat sekitar.');
          ?>
          <p><?= nl2br(esc(trim($introText))) ?></p>
        </div>

        <div class="overview-benefits-group">
          <h3 class="benefits-heading">ESG Benefit for Company:</h3>
          <ul class="benefits-list">
            <li>Risk Management</li>
            <li>Future-Proofing</li>
            <li>Build Trust &amp; Reputation</li>
            <li>Marketing Initiatives</li>
            <li>Global Supply Chain Resilience</li>
          </ul>
        </div>
      </div>
      <div class="overview-right">
        <div class="overview-img-wrap">
          <img src="<?= esg_url('assets/img/overview.webp') ?>" alt="Overview Investor Daily ESG" class="overview-img">
        </div>
      </div>
    </div>
  </div>
</section>
