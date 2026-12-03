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
          <p>
            Isu keberlanjutan kini menjadi fokus utama yang mendorong adopsi prinsip ESG di berbagai sektor bisnis. Penerapan tata kelola ini terbukti memberikan dampak positif bagi lingkungan dan masyarakat, memperkuat daya saing, menjaga kepercayaan pemangku kepentingan, serta menarik minat investor. Namun, tingkat pemahaman dan implementasi riil di lapangan masih sangat bervariasi.
          </p>
          <p>
            Oleh karena itu, kampanye dan inisiatif hijau perusahaan tidak hanya mendapatkan eksposur melalui publikasi di GreenLab, tetapi juga diamplifikasi secara strategis melalui ajang Apresiasi ESG. Diselenggarakan oleh Investor Daily, acara ini memberikan penghargaan tertinggi bagi perusahaan yang telah membuktikan komitmen ESG secara konkret, sekaligus memotivasi pelaku industri lain untuk mengambil langkah serupa.
          </p>
          <p>
            Metodologi penilaian Apresiasi ESG memadukan riset kualitatif dan kuantitatif yang dikurasi secara ketat oleh tim riset Datasatu.com bersama redaksi Beritasatu. Tahap kurasi awal mencakup pengumpulan data sekunder berupa laporan keberlanjutan dan publikasi media untuk menentukan nominasi. Evaluasi ini didasarkan pada indikator Lingkungan (efisiensi energi, inovasi hijau), indikator Sosial (pemberdayaan masyarakat, kontribusi sosial), dan indikator Tata Kelola (transparansi, operasional berkelanjutan, peningkatan kapasitas SDM).
          </p>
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
        <h3 class="about-stats-heading">Bersama Membangun Keberlanjutan</h3>
        <div class="about-stats-grid">
          <div class="about-stat-col">
            <div class="map-stat-number" data-target="8" data-prefix="">8</div>
            <div class="about-stat-label">CATEGORIES</div>
          </div>
          <div class="about-stat-col">
            <div class="map-stat-number" data-target="150" data-prefix="&plusmn;">&plusmn;150</div>
            <div class="about-stat-label">AUDIENCES</div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
