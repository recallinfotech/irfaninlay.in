<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<?php
$banners = $banners ?? [];
if (empty($banners)) {
    $banners = [[
        'eyebrow'            => 'Irfan Handicrafts · Bespoke Marble Flooring & Heritage Craft',
        'title'              => 'Crafted with Tradition, Designed for Elegance',
        'subtitle'           => 'Discover custom Makrana marble floor inlays replacing ordinary tiles, alongside handcrafted wooden, marble, and antique brass creations for timeless spaces.',
        'image'              => 'assets/images/hero_irfan_handicrafts_1794927491131.jpg',
        'image_alt'          => 'Irfan Handicrafts luxury showroom',
        'primary_btn_text'   => 'Explore Collection',
        'primary_btn_link'   => '/products',
        'secondary_btn_text' => 'Contact Us',
        'secondary_btn_link' => '/contact',
    ]];
}
$galleryJson = array_map(static function ($item) {
    return [
        'url'                => asset_url($item['image']),
        'mediaType'          => $item['media_type'],
        'videoUrl'           => ! empty($item['video_url']) ? asset_url($item['video_url']) : '',
        'title'              => $item['title'],
        'subtitle'           => $item['media_type'] === 'video' ? "{$item['category']} · Video Reel" : $item['category'],
        'caption'            => $item['description'] ?? '',
        'enquiryProductName' => $item['title'],
    ];
}, $galleryPreview);
?>

<!-- 1. Hero Banner Section (DB-managed) -->
<section class="relative min-h-[76vh] lg:min-h-[82vh] flex items-center overflow-hidden bg-[#291C13]" id="hero-banner-carousel">
  <?php foreach ($banners as $idx => $banner): ?>
    <?php
    $pLink = $banner['primary_btn_link'] ?? '/products';
    $pHref = preg_match('#^https?://#i', $pLink) ? $pLink : base_url(ltrim($pLink, '/'));
    $sLink = $banner['secondary_btn_link'] ?? '/contact';
    $sHref = preg_match('#^https?://#i', $sLink) ? $sLink : base_url(ltrim($sLink, '/'));
    ?>
    <div class="hero-slide <?= $idx === 0 ? 'block' : 'hidden' ?> relative w-full min-h-[76vh] lg:min-h-[82vh] flex items-center">
      <img
        src="<?= esc(asset_url($banner['image'])) ?>"
        alt="<?= esc($banner['image_alt'] ?: $banner['title']) ?>"
        class="absolute inset-0 w-full h-full object-cover"
      />
      <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-[#1E140D]/90 via-[#291C13]/65 to-[#291C13]/25"></div>

      <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="max-w-2xl">
          <?php if (! empty($banner['eyebrow'])): ?>
          <p class="text-xs sm:text-sm font-medium tracking-[0.18em] uppercase text-[#E9DDC9] mb-4">
            <?= esc($banner['eyebrow']) ?>
          </p>
          <?php endif; ?>

          <?php if ($idx === 0): ?>
          <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.5rem] font-semibold leading-[1.12] text-[#FAF8F3] mb-6">
            <?= esc($banner['title']) ?>
          </h1>
          <?php else: ?>
          <h2 class="font-serif text-4xl sm:text-5xl lg:text-[3.5rem] font-semibold leading-[1.12] text-[#FAF8F3] mb-6">
            <?= esc($banner['title']) ?>
          </h2>
          <?php endif; ?>

          <?php if (! empty($banner['subtitle'])): ?>
          <p class="text-base sm:text-lg text-[#E9DDC9]/90 leading-relaxed max-w-xl mb-9">
            <?= esc($banner['subtitle']) ?>
          </p>
          <?php endif; ?>

          <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
            <?php if (! empty($banner['primary_btn_text'])): ?>
            <a href="<?= esc($pHref) ?>" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-lg bg-[#B38A4A] text-[#FAF8F3] text-sm font-medium hover:bg-[#9E773C] transition-colors whitespace-nowrap">
              <span><?= esc($banner['primary_btn_text']) ?></span>
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
            <?php endif; ?>
            <?php if (! empty($banner['secondary_btn_text'])): ?>
            <a href="<?= esc($sHref) ?>" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-lg border border-[#FAF8F3]/35 bg-[#FAF8F3]/10 backdrop-blur-sm text-[#FAF8F3] text-sm font-medium hover:bg-[#FAF8F3]/20 transition-colors whitespace-nowrap">
              <span><?= esc($banner['secondary_btn_text']) ?></span>
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <?php if (count($banners) > 1): ?>
  <div class="absolute bottom-6 right-6 z-20 flex items-center gap-2">
    <?php foreach ($banners as $idx => $banner): ?>
      <button type="button" data-slide-dot="<?= $idx ?>" aria-label="Show banner <?= $idx + 1 ?>" class="hero-dot h-2.5 rounded-full transition-all <?= $idx === 0 ? 'w-7 bg-[#B38A4A]' : 'w-2.5 bg-[#FAF8F3]/45 hover:bg-[#FAF8F3]/80' ?>"></button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<!-- 2. Product Categories -->
<section class="py-16 lg:py-24 bg-[#FAF8F3]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
      <div class="max-w-2xl">
        <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">Curated Disciplines</p>
        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#493324]">Explore by Craft Category</h2>
      </div>
      <a href="<?= site_url('products') ?>" class="inline-flex items-center gap-2 text-sm font-medium text-[#493324] hover:text-[#B38A4A] transition-colors whitespace-nowrap">
        <span>View Full Catalogue</span>
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
    </div>

    <?php if (! empty($spotlightCategory)): ?>
    <a href="<?= site_url('products') . '?category=' . urlencode($spotlightCategory['slug']) ?>" class="group mb-8 grid grid-cols-1 lg:grid-cols-12 bg-white rounded-xl overflow-hidden border border-[#493324]/12 shadow-[0_8px_28px_-14px_rgba(73,51,36,0.16)] hover:-translate-y-0.5 transition-all duration-200 items-stretch">
      <div class="lg:col-span-7 aspect-[4/3] lg:aspect-auto lg:min-h-[320px] overflow-hidden bg-[#E9DDC9]/40">
        <img src="<?= esc(asset_url($spotlightCategory['image'])) ?>" alt="<?= esc($spotlightCategory['name']) ?>" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]" />
      </div>
      <div class="lg:col-span-5 p-7 sm:p-9 flex flex-col justify-center">
        <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">Signature Architectural Craft · Priced per Sq. Ft.</p>
        <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-[#493324] mb-3"><?= esc($spotlightCategory['name']) ?></h3>
        <p class="text-sm sm:text-base text-[#5C534A] leading-relaxed mb-6"><?= esc($spotlightCategory['description']) ?></p>
        <span class="inline-flex items-center gap-2 text-sm font-semibold text-[#493324] group-hover:text-[#B38A4A] transition-colors">
          <span>Explore Flooring Designs</span>
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
        </span>
      </div>
    </a>
    <?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
      <?php foreach ($classicCategories as $category): ?>
      <a href="<?= site_url('products') . '?category=' . urlencode($category['slug']) ?>" class="group block bg-white rounded-xl overflow-hidden border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.14)] hover:-translate-y-0.5 hover:shadow-[0_14px_30px_-14px_rgba(73,51,36,0.2)] transition-all duration-200">
        <div class="aspect-[4/3] overflow-hidden bg-[#E9DDC9]/40">
          <img src="<?= esc(asset_url($category['image'])) ?>" alt="<?= esc($category['name']) ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]" />
        </div>
        <div class="p-5 flex items-start justify-between gap-4">
          <div>
            <h3 class="font-serif text-xl font-semibold text-[#292521] group-hover:text-[#493324] mb-1.5"><?= esc($category['name']) ?></h3>
            <p class="text-sm text-[#5C534A] leading-relaxed line-clamp-2"><?= esc($category['description']) ?></p>
          </div>
          <svg class="w-5 h-5 text-[#B38A4A] shrink-0 mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. Featured Products -->
<section class="py-16 lg:py-24 bg-[#E9DDC9]/35 border-y border-[#493324]/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
      <div class="max-w-2xl">
        <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">Signature Creations</p>
        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#493324]">Featured Handicraft &amp; Flooring Collection</h2>
      </div>
      <a href="<?= site_url('products') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-[#493324]/25 bg-white/70 text-sm font-medium text-[#493324] hover:bg-white transition-colors whitespace-nowrap self-start md:self-auto">
        <span>Browse All Products</span>
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ($featuredProducts as $product): ?>
        <?= view('frontend/partials/product_card', ['product' => $product, 'settings' => $settings]) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. About Us Preview -->
<section class="py-16 lg:py-24 bg-[#FAF8F3]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-stretch">
      <div class="lg:col-span-6">
        <div class="rounded-xl overflow-hidden bg-[#E9DDC9]/40 h-full min-h-[320px]">
          <img src="<?= esc(asset_url('assets/images/artisan_marble_inlay_work_1794936231038.jpg')) ?>" alt="Artisans hand-chiseling stone inlay patterns onto Makrana marble flooring slabs" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>

      <div class="lg:col-span-6 flex flex-col justify-center py-2">
        <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-3">Heritage &amp; Guild</p>
        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#493324] mb-5">Three Generations of Honest Handcraft</h2>
        <p class="text-base text-[#5C534A] leading-relaxed mb-4">
          Modern homeowners increasingly prefer custom-inlaid Makrana marble flooring over mass-produced tiles.
          At <?= esc($settings['brand_name']) ?>, our master stone-inlay artisans, woodcarvers, and Moradabad brassworkers
          craft bespoke floor medallions, borders, and heirloom decor built to endure for decades.
        </p>
        <p class="text-base text-[#5C534A] leading-relaxed mb-8">
          Every slab and carved piece is measured to your exact inches or square footage, hand-finished by guild
          craftspeople, and delivered with site-ready precision.
        </p>

        <div class="grid grid-cols-3 gap-6 py-6 border-y border-[#493324]/12 mb-8">
          <div>
            <p class="font-serif text-2xl sm:text-3xl font-semibold text-[#493324] tabular-nums">35+</p>
            <p class="text-xs text-[#5C534A] mt-1">Years of Craft Lineage</p>
          </div>
          <div>
            <p class="font-serif text-2xl sm:text-3xl font-semibold text-[#493324] tabular-nums">120+</p>
            <p class="text-xs text-[#5C534A] mt-1">Guild Artisans</p>
          </div>
          <div>
            <p class="font-serif text-2xl sm:text-3xl font-semibold text-[#493324] tabular-nums">100%</p>
            <p class="text-xs text-[#5C534A] mt-1">Hand-Finished Objects</p>
          </div>
        </div>

        <div>
          <a href="<?= site_url('about') ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A] transition-colors whitespace-nowrap">
            <span>Read More</span>
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5. Our Services -->
<section class="py-16 lg:py-24 bg-[#E9DDC9]/35 border-y border-[#493324]/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
      <div class="max-w-2xl">
        <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">Capabilities</p>
        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#493324]">Our Craft &amp; Commission Services</h2>
      </div>
      <a href="<?= site_url('services') ?>" class="inline-flex items-center gap-2 text-sm font-medium text-[#493324] hover:text-[#B38A4A] transition-colors whitespace-nowrap">
        <span>Explore All Services</span>
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ($services as $service): ?>
      <div class="flex flex-col bg-white rounded-xl p-6 border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.12)]">
        <div class="w-11 h-11 rounded-lg bg-[#E9DDC9]/70 text-[#493324] flex items-center justify-center mb-5">
          <?= service_icon_svg($service['icon_name'] ?? 'Hammer', 'w-5 h-5') ?>
        </div>
        <h3 class="font-serif text-xl font-semibold text-[#292521] mb-2.5"><?= esc($service['title']) ?></h3>
        <p class="text-sm text-[#5C534A] leading-relaxed mb-6 flex-1"><?= esc($service['summary']) ?></p>
        <a href="<?= site_url('services') ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#493324] hover:text-[#B38A4A] transition-colors">
          <span>Service Details</span>
          <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. Image & Workshop Video Gallery Preview -->
<section class="py-16 lg:py-24 bg-[#FAF8F3]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
      <div class="max-w-2xl">
        <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">Visual &amp; Video Archive</p>
        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#493324]">Artisans at Work &amp; Finished Spaces</h2>
      </div>
      <a href="<?= site_url('gallery') ?>" class="inline-flex items-center gap-2 text-sm font-medium text-[#493324] hover:text-[#B38A4A] transition-colors whitespace-nowrap">
        <span>Open Full Gallery &amp; Videos</span>
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
    </div>

    <div class="columns-1 sm:columns-2 lg:columns-3 gap-6 space-y-6">
      <?php foreach ($galleryPreview as $idx => $item): ?>
      <button type="button" onclick='openLightbox(<?= json_encode($galleryJson, JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= $idx ?>)' class="group relative block w-full text-left break-inside-avoid rounded-xl overflow-hidden bg-[#E9DDC9]/40 border border-[#493324]/10">
        <div class="<?= esc($item['aspect_class']) ?>">
          <?php if ($item['media_type'] === 'video' && ! empty($item['video_url'])): ?>
            <video src="<?= esc(asset_url($item['video_url'])) ?>" poster="<?= esc(asset_url($item['image'])) ?>" muted loop playsinline autoplay class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]"></video>
          <?php else: ?>
            <img src="<?= esc(asset_url($item['image'])) ?>" alt="<?= esc($item['title']) ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]" />
          <?php endif; ?>
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#1F150E]/85 via-[#1F150E]/25 to-transparent flex flex-col justify-end p-5 transition-opacity duration-200 <?= $item['media_type'] === 'video' ? 'opacity-100' : 'opacity-0 group-hover:opacity-100' ?>">
          <div class="flex items-center justify-between gap-3 text-[#FAF8F3]">
            <div>
              <p class="text-xs text-[#E9DDC9] mb-0.5"><?= esc($item['media_type'] === 'video' ? "{$item['category']} · Video" : $item['category']) ?></p>
              <p class="font-serif text-base font-medium"><?= esc($item['title']) ?></p>
            </div>
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#FAF8F3]/20 backdrop-blur-sm shrink-0">
              <?php if ($item['media_type'] === 'video'): ?>
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><polygon points="6 3 20 12 6 21 6 3"/></svg>
              <?php else: ?>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              <?php endif; ?>
            </span>
          </div>
        </div>
      </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 7. Why Choose Us -->
<section class="py-16 lg:py-24 bg-[#493324] text-[#FAF8F3]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mb-12">
      <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">The Irfan Standard</p>
      <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#FAF8F3]">Why Collectors &amp; Architects Choose Us</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 border-t border-[#FAF8F3]/15 pt-10">
      <?php foreach ($whyChooseUs as $pillar): ?>
      <div class="space-y-3">
        <span class="font-serif text-2xl font-medium text-[#B38A4A] tabular-nums block"><?= esc($pillar['number']) ?>.</span>
        <h3 class="font-serif text-xl font-semibold text-[#FAF8F3]"><?= esc($pillar['title']) ?></h3>
        <p class="text-sm text-[#E9DDC9]/85 leading-relaxed"><?= esc($pillar['description']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 8. Contact CTA -->
<?= view('frontend/partials/contact_cta_banner', ['settings' => $settings]) ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  (function () {
    var slides = document.querySelectorAll('.hero-slide');
    var dots = document.querySelectorAll('.hero-dot');
    if (slides.length <= 1) return;
    var current = 0;
    function showSlide(idx) {
      slides.forEach(function (s, i) { s.classList.toggle('hidden', i !== idx); });
      dots.forEach(function (d, i) {
        d.classList.toggle('w-7', i === idx);
        d.classList.toggle('bg-[#B38A4A]', i === idx);
        d.classList.toggle('w-2.5', i !== idx);
        d.classList.toggle('bg-[#FAF8F3]/45', i !== idx);
      });
      current = idx;
    }
    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        showSlide(Number(dot.getAttribute('data-slide-dot')));
      });
    });
    setInterval(function () { showSlide((current + 1) % slides.length); }, 6500);
  })();
</script>
<?= $this->endSection() ?>
