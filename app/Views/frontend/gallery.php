<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<?php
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
}, $items);
?>
<div class="bg-[#FAF8F3] min-h-screen">
  <section class="bg-[#E9DDC9]/45 border-b border-[#493324]/10 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-3">Atelier Archive &amp; Workshop Films</p>
      <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-[#493324] mb-4">
        Handicraft &amp; Flooring Gallery
      </h1>
      <p class="text-base sm:text-lg text-[#5C534A] max-w-2xl leading-relaxed">
        Explore completed Makrana marble floor inlays, woodcarving, Moradabad brassware, and live workshop video reels
        of our artisans at work.
      </p>
    </div>
  </section>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="flex flex-wrap items-center gap-2 pb-8 mb-10 border-b border-[#493324]/12">
      <?php foreach ($galleryCategories as $cat): ?>
        <?php
        $isActive = $activeCategory === $cat;
        $url      = $cat === 'All' ? site_url('gallery') : site_url('gallery') . '?category=' . urlencode($cat);
        ?>
        <a
          href="<?= esc($url) ?>"
          class="px-4 py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors <?= $isActive ? 'bg-[#493324] text-[#FAF8F3]' : 'bg-white border border-[#493324]/15 text-[#493324] hover:bg-[#E9DDC9]/50' ?>"
        >
          <?= esc($cat) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($items)): ?>
      <div class="bg-white rounded-xl p-12 text-center border border-[#493324]/10">
        <p class="font-serif text-xl text-[#493324]">No gallery items in this category yet.</p>
      </div>
    <?php else: ?>
    <div class="columns-1 sm:columns-2 lg:columns-3 gap-6 space-y-6">
      <?php foreach ($items as $idx => $item): ?>
      <div class="group relative break-inside-avoid rounded-xl overflow-hidden bg-white border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.14)]">
        <button type="button" onclick='openLightbox(<?= json_encode($galleryJson, JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= $idx ?>)' class="relative block w-full text-left">
          <div class="<?= esc($item['aspect_class']) ?> bg-[#E9DDC9]/40">
            <?php if ($item['media_type'] === 'video' && ! empty($item['video_url'])): ?>
              <video src="<?= esc(asset_url($item['video_url'])) ?>" poster="<?= esc(asset_url($item['image'])) ?>" muted loop playsinline autoplay class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]"></video>
            <?php else: ?>
              <img src="<?= esc(asset_url($item['image'])) ?>" alt="<?= esc($item['title']) ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]" />
            <?php endif; ?>
          </div>

          <div class="absolute inset-0 bg-gradient-to-t from-[#1F150E]/85 via-[#1F150E]/20 to-transparent flex flex-col justify-end p-5 transition-opacity duration-200 <?= $item['media_type'] === 'video' ? 'opacity-100' : 'opacity-0 group-hover:opacity-100' ?>">
            <div class="flex items-center justify-between gap-3 text-[#FAF8F3]">
              <div>
                <p class="text-xs text-[#E9DDC9] mb-0.5">
                  <?= esc($item['media_type'] === 'video' ? "{$item['category']} · Video Reel" : $item['category']) ?>
                </p>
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

        <div class="p-4 flex items-center justify-between gap-3">
          <div class="min-w-0">
            <h3 class="font-serif text-base font-semibold text-[#292521] truncate"><?= esc($item['title']) ?></h3>
            <?php if (! empty($item['description'])): ?>
            <p class="text-xs text-[#5C534A] line-clamp-2 mt-0.5"><?= esc($item['description']) ?></p>
            <?php endif; ?>
          </div>
          <?php if (! empty($item['linked_product_slug'])): ?>
          <a href="<?= site_url('products/' . $item['linked_product_slug']) ?>" class="shrink-0 text-xs font-medium text-[#493324] hover:text-[#B38A4A] whitespace-nowrap">
            View Craft →
          </a>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
