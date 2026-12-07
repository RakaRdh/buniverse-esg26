<header class="site-header" id="header">
  <div class="container">
    <div class="header-inner">
      
      <?php /* Brand lockup with B-Universe Logo */ ?>
      <?php $isSubPage = trim((string) uri_string(), '/') !== ''; ?>
      <div class="brand-lockup">
        <a href="<?= $isSubPage ? esg_url('/') : '#home' ?>" class="brand-logo-link brand-logo-link-a" aria-label="B-Universe">
          <img src="<?= esg_url('assets/img/buniverse.webp') ?>" alt="B-Universe" class="brand-logo-ids" style="height: 38px;">
        </a>
      </div>

      <?php /* Right Group: Navigation links */ ?>
      <div class="header-right-group">
        <nav class="site-nav" id="siteNav" aria-label="Main Navigation">
          <div class="mobile-nav-header">
            <button class="nav-close-btn" id="navCloseBtn" aria-label="Close navigation menu">&times;</button>
          </div>
          <?php
            $navItems = !empty($site['nav_items']) ? $site['nav_items'] : [
                ['label' => 'Home', 'url' => '#home'],
                ['label' => 'Overview', 'url' => '#overview'],
                ['label' => 'About Us', 'url' => '#about-us'],
                ['label' => 'Categories', 'url' => '#categories'],
                ['label' => 'Schedule', 'url' => '#schedule'],
                ['label' => 'News', 'url' => '#news'],
                ['label' => 'Gallery', 'url' => '#gallery'],
            ];
            $hasScheduleNav = false;
            $hasNewsNav = false;
            $hasGalleryNav = false;
            foreach ($navItems as $item) {
                $u = strtolower(trim((string) ($item['url'] ?? '')));
                if ($u === '#schedule') $hasScheduleNav = true;
                if ($u === '#news') $hasNewsNav = true;
                if ($u === '#gallery') $hasGalleryNav = true;
            }
            if (!$hasScheduleNav) {
                $navItems[] = ['label' => 'Schedule', 'url' => '#schedule'];
            }
            if (!$hasNewsNav) {
                $navItems[] = ['label' => 'News', 'url' => '#news'];
            }
            if (!$hasGalleryNav) {
                $navItems[] = ['label' => 'Gallery', 'url' => '#gallery'];
            }
            foreach ($navItems as $idx => $item):
              $navHref = (string) ($item['url'] ?? '#');
              if ($isSubPage && str_starts_with($navHref, '#')) {
                  $navHref = esg_url('/') . $navHref;
              }
              $isGalleryActive = $isSubPage && str_ends_with($navHref, '#gallery');
          ?>
            <a href="<?= esc($navHref) ?>" class="nav-link <?= (!$isSubPage && $idx === 0) || $isGalleryActive ? 'active' : '' ?>">
              <?= esc($item['label']) ?>
            </a>
          <?php endforeach; ?>
          <?php if (!empty($site['cta_ticket_active'])): ?>
            <a href="<?= esc($site['ticket_url']) ?>" class="btn-ticket btn-ticket-mobile" data-track-ticket="true" target="_blank" rel="noopener noreferrer">
              <?= esc($site['cta_ticket_label'] ?? 'Get Tickets') ?>
            </a>
          <?php endif; ?>
        </nav>

        <?php if (!empty($site['cta_ticket_active'])): ?>
          <a href="<?= esc($site['ticket_url']) ?>" class="btn-ticket btn-ticket-desktop" data-track-ticket="true" target="_blank" rel="noopener noreferrer">
            <?= esc($site['cta_ticket_label'] ?? 'Get Tickets') ?>
          </a>
        <?php endif; ?>
        
        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu">
          <img src="<?= esg_url('assets/img/hamburger.svg') ?>" alt="Menu" class="nav-toggle-icon" width="26" height="18">
        </button>
      </div>

    </div>
  </div>
</header>
