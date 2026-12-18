<?php
/** @var array $settings */
/** @var array $categories */
/** @var array $seo */
$brandName    = $settings['brand_name'] ?? 'Irfan Handicrafts';
$brandLogo    = $settings['logo'] ?? '';
$whatsappNum  = $settings['whatsapp_number'] ?? '919720658144';
$activeNav    = $activeNav ?? '';
$seoTitle     = $seo['title'] ?? ($settings['meta_title'] ?? $brandName);
$seoDesc      = $seo['description'] ?? ($settings['meta_description'] ?? '');
$seoCanonical = $seo['canonical'] ?? current_url();
$seoRobots    = $seo['robots'] ?? 'index, follow';
$seoOgType    = $seo['ogType'] ?? 'website';
$seoOgImage   = $seo['ogImage'] ?? asset_url($settings['default_og_image'] ?? 'assets/images/hero_irfan_handicrafts_1794927491131.jpg');
$jsonLdList   = $seo['jsonLd'] ?? [];
if (isset($jsonLdList['@context'])) {
    $jsonLdList = [$jsonLdList];
}
$navLinks = [
    ['key' => 'home', 'label' => 'Home', 'url' => base_url('/')],
    ['key' => 'about', 'label' => 'About Us', 'url' => site_url('about')],
    ['key' => 'services', 'label' => 'Services', 'url' => site_url('services')],
    ['key' => 'products', 'label' => 'Products', 'url' => site_url('products')],
    ['key' => 'gallery', 'label' => 'Gallery', 'url' => site_url('gallery')],
    ['key' => 'contact', 'label' => 'Contact Us', 'url' => site_url('contact')],
];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= esc($seoTitle) ?></title>
    <meta name="description" content="<?= esc($seoDesc) ?>" />
    <meta name="robots" content="<?= esc($seoRobots) ?>" />
    <meta name="author" content="<?= esc($brandName) ?>" />
    <meta name="theme-color" content="#0E4D2B" />
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>" />
    <link rel="manifest" href="<?= base_url('site.webmanifest') ?>" />
    <link rel="canonical" href="<?= esc($seoCanonical) ?>" />

    <meta property="og:site_name" content="<?= esc($brandName) ?>" />
    <meta property="og:locale" content="en_IN" />
    <meta property="og:title" content="<?= esc($seoTitle) ?>" />
    <meta property="og:description" content="<?= esc($seoDesc) ?>" />
    <meta property="og:type" content="<?= esc($seoOgType) ?>" />
    <meta property="og:url" content="<?= esc($seoCanonical) ?>" />
    <?php if ($seoOgImage !== ''): ?>
    <meta property="og:image" content="<?= esc($seoOgImage) ?>" />
    <?php endif; ?>

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= esc($seoTitle) ?>" />
    <meta name="twitter:description" content="<?= esc($seoDesc) ?>" />
    <?php if ($seoOgImage !== ''): ?>
    <meta name="twitter:image" content="<?= esc($seoOgImage) ?>" />
    <?php endif; ?>

    <?php foreach ($jsonLdList as $schema): ?>
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php endforeach; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              serif: ['"Playfair Display"', 'Georgia', 'serif'],
              sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            },
          },
        },
      };
    </script>
    <style>
      body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
      h1, h2, h3, .font-serif { font-family: 'Playfair Display', Georgia, serif; }
      .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }
    </style>
  </head>
  <body class="bg-[#FAF7F0] text-[#1B241E] antialiased selection:bg-[#C48F23]/20 selection:text-[#0E4D2B]">
    <div class="min-h-screen flex flex-col">
      <!-- Sticky Header -->
      <header id="site-header" class="sticky top-0 z-40 transition-shadow duration-200 bg-[#FAF7F0]/95 backdrop-blur-md border-b border-[#0E4D2B]/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-8">
          <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-2.5 font-serif text-xl sm:text-2xl font-semibold tracking-tight text-[#0E4D2B] whitespace-nowrap shrink-0">
            <?php if (! empty($brandLogo)): ?>
              <img src="<?= esc(asset_url($brandLogo)) ?>" alt="<?= esc($brandName) ?>" class="h-10 sm:h-11 w-auto max-w-[180px] object-contain" />
            <?php else: ?>
              <?= esc($brandName) ?>
            <?php endif; ?>
          </a>

          <nav aria-label="Primary Navigation" class="hidden lg:flex items-center gap-7 text-sm font-medium text-[#1B241E]">
            <?php foreach ($navLinks as $link): ?>
              <?php $isActive = $activeNav === $link['key']; ?>
              <a
                href="<?= esc($link['url']) ?>"
                class="relative py-1 whitespace-nowrap shrink-0 transition-colors duration-150 <?= $isActive ? 'text-[#0E4D2B] font-semibold after:content-[\'\'] after:absolute after:left-0 after:right-0 after:-bottom-0.5 after:h-[1.5px] after:bg-[#C48F23]' : 'text-[#4B564D] hover:text-[#0E4D2B]' ?>"
              >
                <?= esc($link['label']) ?>
              </a>
            <?php endforeach; ?>
          </nav>

          <div class="flex items-center gap-3 shrink-0">
            <a
              href="<?= esc(whatsapp_general_url($whatsappNum, $brandName)) ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0E4D2B] text-[#FAF7F0] text-xs font-medium hover:bg-[#0A391F] transition-colors whitespace-nowrap shrink-0"
            >
              <svg class="w-3.5 h-3.5 text-[#EFE7D4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
              <span>WhatsApp Enquiry</span>
            </a>

            <button
              type="button"
              id="mobile-menu-toggle"
              aria-expanded="false"
              aria-label="Open navigation menu"
              class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg border border-[#0E4D2B]/15 text-[#0E4D2B] hover:bg-[#EFE7D4]/50 transition-colors"
            >
              <svg id="menu-icon-open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
              <svg id="menu-icon-close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
          </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-[#0E4D2B]/10 bg-[#FAF7F0] px-4 py-4 space-y-1">
          <nav aria-label="Mobile Navigation" class="flex flex-col space-y-1">
            <?php foreach ($navLinks as $link): ?>
              <?php $isActive = $activeNav === $link['key']; ?>
              <a
                href="<?= esc($link['url']) ?>"
                class="px-3 py-2.5 rounded-lg text-sm font-medium <?= $isActive ? 'bg-[#EFE7D4]/70 text-[#0E4D2B] font-semibold' : 'text-[#4B564D] hover:bg-[#EFE7D4]/40' ?>"
              >
                <?= esc($link['label']) ?>
              </a>
            <?php endforeach; ?>
            <a
              href="<?= esc(whatsapp_general_url($whatsappNum, $brandName)) ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="mt-2 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-[#0E4D2B] text-[#FAF7F0] text-sm font-medium"
            >
              <span>WhatsApp Enquiry</span>
            </a>
          </nav>
        </div>
      </header>

      <main class="flex-1">
        <?= $this->renderSection('content') ?>
      </main>

      <!-- Footer -->
      <footer class="bg-[#0E4D2B] text-[#FAF7F0] border-t border-[#C48F23]/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">
            <div class="lg:col-span-4 space-y-4">
              <a href="<?= base_url('/') ?>" class="inline-block font-serif text-2xl font-semibold text-[#FAF7F0]">
                <?php if (! empty($brandLogo)): ?>
                  <img src="<?= esc(asset_url($brandLogo)) ?>" alt="<?= esc($brandName) ?>" class="h-12 w-auto max-w-[200px] object-contain" />
                <?php else: ?>
                  <?= esc($brandName) ?>
                <?php endif; ?>
              </a>
              <p class="text-sm leading-relaxed text-[#EFE7D4]/85 max-w-sm">
                <?= esc($settings['footer_about'] ?? '') ?>
              </p>
              <div class="pt-2">
                <a
                  href="<?= esc(whatsapp_general_url($whatsappNum, $brandName)) ?>"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#C48F23] text-[#FAF7F0] text-xs font-medium hover:bg-[#A8791B] transition-colors whitespace-nowrap"
                >
                  <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                  <span>Enquire on WhatsApp</span>
                </a>
              </div>
              <div class="flex flex-wrap items-center gap-4 pt-3 text-xs text-[#EFE7D4]/80">
                <?php if (! empty($settings['instagram_url'])): ?>
                <a href="<?= esc($settings['instagram_url']) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-[#C48F23] transition-colors">Instagram</a>
                <?php endif; ?>
                <?php if (! empty($settings['facebook_url'])): ?>
                <span aria-hidden="true" class="text-[#EFE7D4]/30">/</span>
                <a href="<?= esc($settings['facebook_url']) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-[#C48F23] transition-colors">Facebook</a>
                <?php endif; ?>
                <?php if (! empty($settings['pinterest_url'])): ?>
                <span aria-hidden="true" class="text-[#EFE7D4]/30">/</span>
                <a href="<?= esc($settings['pinterest_url']) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-[#C48F23] transition-colors">Pinterest</a>
                <?php endif; ?>
                <?php if (! empty($settings['linkedin_url'])): ?>
                <span aria-hidden="true" class="text-[#EFE7D4]/30">/</span>
                <a href="<?= esc($settings['linkedin_url']) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-[#C48F23] transition-colors">LinkedIn</a>
                <?php endif; ?>
              </div>
            </div>

            <div class="lg:col-span-2 space-y-4">
              <h3 class="font-sans text-xs font-semibold tracking-wider uppercase text-[#C48F23]">Quick Links</h3>
              <ul class="space-y-2.5 text-sm text-[#EFE7D4]/85">
                <?php foreach ($navLinks as $link): ?>
                <li><a href="<?= esc($link['url']) ?>" class="hover:text-[#FAF7F0] transition-colors"><?= esc($link['label']) ?></a></li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="lg:col-span-3 space-y-4">
              <h3 class="font-sans text-xs font-semibold tracking-wider uppercase text-[#C48F23]">Craft Categories</h3>
              <ul class="space-y-2.5 text-sm text-[#EFE7D4]/85">
                <?php foreach (array_slice($categories, 0, 7) as $cat): ?>
                <li>
                  <a href="<?= site_url('products') . '?category=' . urlencode($cat['slug']) ?>" class="hover:text-[#FAF7F0] transition-colors">
                    <?= esc($cat['name']) ?>
                  </a>
                </li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="lg:col-span-3 space-y-4">
              <h3 class="font-sans text-xs font-semibold tracking-wider uppercase text-[#C48F23]">Atelier Contact</h3>
              <ul class="space-y-3 text-sm text-[#EFE7D4]/85">
                <li>
                  <p class="leading-relaxed">
                    <?= esc($settings['address_line1'] ?? '') ?><br />
                    <?php if (! empty($settings['address_line2'])): ?>
                    <?= esc($settings['address_line2']) ?><br />
                    <?php endif; ?>
                    <?= esc($settings['city_state_pin'] ?? '') ?>, <?= esc($settings['country'] ?? 'India') ?>
                  </p>
                </li>
                <li>
                  <a href="tel:<?= esc(preg_replace('/\s+/', '', $settings['phone_display'] ?? '')) ?>" class="hover:text-[#FAF7F0] tabular-nums">
                    <?= esc($settings['phone_display'] ?? '') ?>
                  </a>
                </li>
                <li>
                  <a href="mailto:<?= esc($settings['email'] ?? '') ?>" class="hover:text-[#FAF7F0] break-all">
                    <?= esc($settings['email'] ?? '') ?>
                  </a>
                </li>
              </ul>
            </div>
          </div>

          <div class="mt-12 pt-8 border-t border-[#FAF7F0]/15 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#EFE7D4]/70">
            <p>&copy; <?= date('Y') ?> <?= esc($brandName) ?>. All rights reserved.</p>
            <div class="flex items-center gap-6">
              <a href="<?= site_url('privacy-policy') ?>" class="hover:text-[#FAF7F0] transition-colors">Privacy Policy</a>
              <a href="<?= site_url('terms-and-conditions') ?>" class="hover:text-[#FAF7F0] transition-colors">Terms &amp; Conditions</a>
              <a href="<?= site_url('admin/login') ?>" class="hover:text-[#FAF7F0] transition-colors">Admin Login</a>
            </div>
          </div>
        </div>
      </footer>
    </div>

    <!-- Global Lightbox Modal for Photos & Workshop Videos -->
    <div id="lightbox-modal" role="dialog" aria-modal="true" class="fixed inset-0 z-50 hidden bg-[#05190F]/95 backdrop-blur-sm flex-col justify-between p-4 sm:p-6">
      <div class="flex items-center justify-between gap-4 text-[#FAF7F0]">
        <div class="min-w-0">
          <p id="lb-subtitle" class="text-xs text-[#EFE7D4]/80 truncate"></p>
          <h3 id="lb-title" class="font-serif text-lg sm:text-xl font-medium truncate"></h3>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <button type="button" id="lb-zoom-btn" aria-label="Toggle zoom" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-[#FAF7F0]/20 text-[#FAF7F0] hover:bg-[#FAF7F0]/10 transition-colors">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" x2="16.65" y1="21" y2="16.65"/><line x1="11" x2="11" y1="8" y2="14"/><line x1="8" x2="14" y1="11" y2="11"/></svg>
          </button>
          <button type="button" id="lb-close-btn" aria-label="Close lightbox" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-[#FAF7F0]/20 text-[#FAF7F0] hover:bg-[#FAF7F0]/10 transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
          </button>
        </div>
      </div>

      <div id="lb-stage" class="relative flex-1 flex items-center justify-center my-4 overflow-hidden">
        <button type="button" id="lb-prev-btn" aria-label="Previous item" class="hidden absolute left-2 sm:left-4 z-10 inline-flex items-center justify-center w-11 h-11 rounded-full bg-[#1B241E]/80 border border-[#FAF7F0]/20 text-[#FAF7F0] hover:bg-[#0E4D2B] transition-colors">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <div id="lb-media-wrap" class="max-h-[72vh] max-w-5xl w-full flex items-center justify-center overflow-auto rounded-lg"></div>
        <button type="button" id="lb-next-btn" aria-label="Next item" class="hidden absolute right-2 sm:right-4 z-10 inline-flex items-center justify-center w-11 h-11 rounded-full bg-[#1B241E]/80 border border-[#FAF7F0]/20 text-[#FAF7F0] hover:bg-[#0E4D2B] transition-colors">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
        </button>
      </div>

      <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#EFE7D4]">
        <div class="flex items-center gap-3">
          <span id="lb-counter" class="tabular-nums text-[#FAF7F0]/80"></span>
          <span id="lb-caption-sep" aria-hidden="true" class="hidden">·</span>
          <span id="lb-caption"></span>
        </div>
        <a id="lb-wa-btn" href="#" target="_blank" rel="noopener noreferrer" class="hidden inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#C48F23] text-[#FAF7F0] text-xs font-medium hover:bg-[#A8791B] transition-colors whitespace-nowrap">
          <span>Enquire About This Craft</span>
        </a>
      </div>
    </div>

    <script>
      (function () {
        var toggle = document.getElementById('mobile-menu-toggle');
        var menu = document.getElementById('mobile-menu');
        var iconOpen = document.getElementById('menu-icon-open');
        var iconClose = document.getElementById('menu-icon-close');
        if (toggle && menu) {
          toggle.addEventListener('click', function () {
            var isOpen = !menu.classList.contains('hidden');
            menu.classList.toggle('hidden', isOpen);
            toggle.setAttribute('aria-expanded', String(!isOpen));
            if (iconOpen && iconClose) {
              iconOpen.classList.toggle('hidden', !isOpen);
              iconClose.classList.toggle('hidden', isOpen);
            }
          });
        }

        var header = document.getElementById('site-header');
        window.addEventListener('scroll', function () {
          if (!header) return;
          if (window.scrollY > 12) {
            header.classList.add('shadow-[0_6px_24px_-12px_rgba(14,77,43,0.16)]');
          } else {
            header.classList.remove('shadow-[0_6px_24px_-12px_rgba(14,77,43,0.16)]');
          }
        }, { passive: true });

        // Lightbox logic
        var modal = document.getElementById('lightbox-modal');
        var lbTitle = document.getElementById('lb-title');
        var lbSubtitle = document.getElementById('lb-subtitle');
        var lbMediaWrap = document.getElementById('lb-media-wrap');
        var lbCounter = document.getElementById('lb-counter');
        var lbCaption = document.getElementById('lb-caption');
        var lbCaptionSep = document.getElementById('lb-caption-sep');
        var lbWaBtn = document.getElementById('lb-wa-btn');
        var lbPrev = document.getElementById('lb-prev-btn');
        var lbNext = document.getElementById('lb-next-btn');
        var lbZoom = document.getElementById('lb-zoom-btn');
        var lbClose = document.getElementById('lb-close-btn');

        var lbItems = [];
        var lbIndex = 0;
        var lbZoomed = false;
        var whatsappNum = <?= json_encode(preg_replace('/[^\d]/', '', $whatsappNum)) ?>;
        var brandName = <?= json_encode($brandName) ?>;

        function renderLightbox() {
          if (!lbItems.length) return;
          var item = lbItems[lbIndex];
          lbZoomed = false;
          lbTitle.textContent = item.title || '';
          lbSubtitle.textContent = item.subtitle || '';
          lbCounter.textContent = (lbIndex + 1) + ' / ' + lbItems.length;
          lbCaption.textContent = item.caption || '';
          lbCaptionSep.classList.toggle('hidden', !item.caption);

          var hasMultiple = lbItems.length > 1;
          lbPrev.classList.toggle('hidden', !hasMultiple);
          lbNext.classList.toggle('hidden', !hasMultiple);

          var isVideo = item.mediaType === 'video' && item.videoUrl;
          lbZoom.classList.toggle('hidden', isVideo);

          lbMediaWrap.innerHTML = '';
          if (isVideo) {
            var video = document.createElement('video');
            video.src = item.videoUrl;
            if (item.url) video.poster = item.url;
            video.controls = true;
            video.autoplay = true;
            video.loop = true;
            video.playsInline = true;
            video.className = 'max-h-[72vh] w-auto max-w-full rounded-lg bg-black shadow-2xl';
            lbMediaWrap.appendChild(video);
          } else {
            var img = document.createElement('img');
            img.src = item.url;
            img.alt = item.title || '';
            img.className = 'max-h-[72vh] w-auto object-contain rounded-lg transition-transform duration-300 cursor-zoom-in';
            img.addEventListener('click', function () {
              lbZoomed = !lbZoomed;
              img.classList.toggle('scale-150', lbZoomed);
              img.classList.toggle('cursor-zoom-out', lbZoomed);
              img.classList.toggle('cursor-zoom-in', !lbZoomed);
            });
            lbMediaWrap.appendChild(img);
          }

          if (item.enquiryProductName) {
            var msg = 'Hello ' + brandName + ', I am interested in ' + item.enquiryProductName + '. Please share more details and pricing.';
            lbWaBtn.href = 'https://wa.me/' + whatsappNum + '?text=' + encodeURIComponent(msg);
            lbWaBtn.classList.remove('hidden');
          } else {
            lbWaBtn.classList.add('hidden');
          }
        }

        window.openLightbox = function (items, index) {
          lbItems = items || [];
          lbIndex = index || 0;
          if (!lbItems.length) return;
          modal.classList.remove('hidden');
          modal.classList.add('flex');
          document.body.style.overflow = 'hidden';
          renderLightbox();
        };

        function closeLightbox() {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
          lbMediaWrap.innerHTML = '';
          document.body.style.overflow = '';
        }

        if (lbClose) lbClose.addEventListener('click', closeLightbox);
        if (modal) modal.addEventListener('click', function (e) { if (e.target === modal) closeLightbox(); });
        if (lbPrev) lbPrev.addEventListener('click', function (e) { e.stopPropagation(); lbIndex = (lbIndex - 1 + lbItems.length) % lbItems.length; renderLightbox(); });
        if (lbNext) lbNext.addEventListener('click', function (e) { e.stopPropagation(); lbIndex = (lbIndex + 1) % lbItems.length; renderLightbox(); });
        if (lbZoom) lbZoom.addEventListener('click', function (e) {
          e.stopPropagation();
          var img = lbMediaWrap.querySelector('img');
          if (!img) return;
          lbZoomed = !lbZoomed;
          img.classList.toggle('scale-150', lbZoomed);
        });
        window.addEventListener('keydown', function (e) {
          if (modal.classList.contains('hidden')) return;
          if (e.key === 'Escape') closeLightbox();
          if (e.key === 'ArrowLeft' && lbItems.length > 1) { lbIndex = (lbIndex - 1 + lbItems.length) % lbItems.length; renderLightbox(); }
          if (e.key === 'ArrowRight' && lbItems.length > 1) { lbIndex = (lbIndex + 1) % lbItems.length; renderLightbox(); }
        });
      })();
    </script>
    <?= $this->renderSection('scripts') ?>
  </body>
</html>
