<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<?php
$brandName   = $settings['brand_name'] ?? 'Irfan Handicrafts';
$whatsappNum = $settings['whatsapp_number'] ?? '919876543210';
$images      = $product['images'] ?? [];
$primaryImg  = $images[0] ?? ['url' => $product['primary_image'] ?? '', 'alt' => $product['name'], 'caption' => ''];
$lbItems     = array_map(static function ($img) use ($product) {
    return [
        'url'                => asset_url($img['url']),
        'mediaType'          => 'image',
        'title'              => $product['name'],
        'subtitle'           => "{$product['category_name']} · {$product['sku']}",
        'caption'            => $img['caption'] ?: $img['alt'],
        'enquiryProductName' => $product['name'],
    ];
}, $images);
?>
<div class="bg-[#FAF8F3]">
  <div class="border-b border-[#493324]/10 bg-[#E9DDC9]/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
      <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-[#5C534A]">
        <a href="<?= base_url('/') ?>" class="hover:text-[#493324] transition-colors">Home</a>
        <span aria-hidden="true">/</span>
        <a href="<?= site_url('products') ?>" class="hover:text-[#493324] transition-colors">Products</a>
        <span aria-hidden="true">/</span>
        <a href="<?= site_url('products') . '?category=' . urlencode($product['category_slug']) ?>" class="hover:text-[#493324] transition-colors">
          <?= esc($product['category_name']) ?>
        </a>
        <span aria-hidden="true">/</span>
        <span class="text-[#493324] font-medium truncate max-w-[240px] sm:max-w-none"><?= esc($product['name']) ?></span>
      </nav>
    </div>
  </div>

  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
      <!-- Left: Gallery + Thumbnails -->
      <div class="lg:col-span-7 space-y-4">
        <div class="relative group rounded-xl overflow-hidden bg-white border border-[#493324]/10 shadow-[0_8px_30px_-14px_rgba(73,51,36,0.16)] aspect-[4/3]">
          <img
            id="pd-main-image"
            src="<?= esc(asset_url($primaryImg['url'])) ?>"
            alt="<?= esc($primaryImg['alt'] ?: $product['name']) ?>"
            class="w-full h-full object-cover cursor-zoom-in transition-transform duration-500 ease-out group-hover:scale-[1.02]"
            onclick="openProductLightbox()"
          />
          <button
            type="button"
            onclick="openProductLightbox()"
            class="absolute bottom-4 right-4 inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-[#292521]/80 backdrop-blur-sm text-[#FAF8F3] text-xs font-medium hover:bg-[#493324] transition-colors"
          >
            <span>Zoom Gallery</span>
          </button>
        </div>

        <p id="pd-main-caption" class="text-xs text-[#5C534A]"><?= esc($primaryImg['caption'] ?? '') ?></p>

        <?php if (count($images) > 1): ?>
        <div class="grid grid-cols-4 sm:grid-cols-5 gap-3 pt-1">
          <?php foreach ($images as $idx => $img): ?>
          <button
            type="button"
            data-thumb-idx="<?= $idx ?>"
            onclick="selectProductImage(<?= $idx ?>)"
            class="pd-thumb rounded-lg overflow-hidden aspect-[4/3] border-2 transition-all <?= $idx === 0 ? 'border-[#493324] shadow-sm' : 'border-transparent opacity-70 hover:opacity-100' ?>"
          >
            <img src="<?= esc(asset_url($img['url'])) ?>" alt="<?= esc($img['alt'] ?: $product['name']) ?>" class="w-full h-full object-cover" />
          </button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Right: Enquiry Module -->
      <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-6">
        <div>
          <div class="flex items-center gap-2 text-xs text-[#5C534A] mb-2">
            <span><?= esc($product['category_name']) ?></span>
            <span aria-hidden="true">·</span>
            <span class="tabular-nums">Ref: <?= esc($product['sku']) ?></span>
          </div>
          <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292521] leading-tight mb-3">
            <?= esc($product['name']) ?>
          </h1>
          <div class="space-y-1">
            <div class="flex items-baseline gap-2.5 flex-wrap">
              <span class="font-serif text-2xl font-semibold text-[#493324] tabular-nums"><?= esc($product['price_display']) ?></span>
              <span class="text-xs font-medium text-[#B38A4A]">(Approx.)</span>
            </div>
            <p class="text-xs text-[#5C534A]">
              <?= esc($product['price_note'] ?: 'Approximate starting price · Final quote varies by custom size (in / sq. ft.)') ?>
            </p>
          </div>
        </div>

        <p class="text-base text-[#5C534A] leading-relaxed"><?= esc($product['full_description']) ?></p>

        <div class="py-5 border-y border-[#493324]/12 space-y-2.5 text-sm">
          <div class="flex items-center justify-between gap-4">
            <span class="text-[#5C534A]">Primary Material</span>
            <span class="font-medium text-[#292521]"><?= esc($product['material']) ?></span>
          </div>
          <div class="flex items-center justify-between gap-4">
            <span class="text-[#5C534A]">Size (Inches / Sq. Ft.)</span>
            <span class="font-medium text-[#292521] tabular-nums text-right"><?= esc($product['dimensions']) ?></span>
          </div>
          <div class="flex items-center justify-between gap-4">
            <span class="text-[#5C534A]">Lead Time</span>
            <span class="font-medium text-[#292521]"><?= esc($product['lead_time']) ?></span>
          </div>
        </div>

        <div class="space-y-3">
          <a
            href="<?= esc(whatsapp_product_url($whatsappNum, $product['name'], $product['sku'], $brandName)) ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A] transition-colors shadow-[0_8px_20px_-8px_rgba(73,51,36,0.45)]"
          >
            <span>Enquire on WhatsApp</span>
          </a>

          <a
            href="<?= site_url('contact') . '?subject=' . urlencode($product['name']) . '&product=' . urlencode($product['slug']) ?>"
            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-[#493324]/25 text-[#493324] text-sm font-medium hover:bg-[#E9DDC9]/45 transition-colors"
          >
            <span>Request Custom Dimensions (in / sq. ft.)</span>
          </a>
        </div>

        <div class="bg-[#E9DDC9]/45 rounded-xl p-4 space-y-2 text-xs text-[#493324]">
          <div class="flex items-center gap-2 font-medium">
            <span class="text-[#B38A4A]">✓</span>
            <span>Direct Guild Craftsmanship — No Intermediary Markups</span>
          </div>
          <div class="flex items-center gap-2 font-medium">
            <span class="text-[#B38A4A]">✓</span>
            <span>Insured Export-Grade Wooden Crating &amp; Packaging</span>
          </div>
        </div>
      </div>
    </div>

    <?php if (! empty($product['specifications'])): ?>
    <div class="mt-16 pt-12 border-t border-[#493324]/12">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-4">
          <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">Craftsmanship Sheet</p>
          <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#493324] mb-3">Product Specifications</h2>
          <p class="text-sm text-[#5C534A] leading-relaxed">
            All standard dimensions are listed in inches or square feet and can be scaled to your room layout.
          </p>
        </div>
        <div class="lg:col-span-8">
          <div class="bg-white rounded-xl border border-[#493324]/10 overflow-hidden">
            <dl class="divide-y divide-[#493324]/10">
              <?php foreach ($product['specifications'] as $spec): ?>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 px-6 py-4 text-sm">
                <dt class="font-medium text-[#5C534A]"><?= esc($spec['label']) ?></dt>
                <dd class="sm:col-span-2 text-[#292521] font-medium tabular-nums"><?= esc($spec['value']) ?></dd>
              </div>
              <?php endforeach; ?>
            </dl>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <?php if (! empty($relatedProducts)): ?>
    <div class="mt-16 pt-12 border-t border-[#493324]/12">
      <div class="flex items-end justify-between gap-4 mb-8">
        <div>
          <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">Complementary Creations</p>
          <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#493324]">You May Also Appreciate</h2>
        </div>
        <a href="<?= site_url('products') ?>" class="text-sm font-medium text-[#493324] hover:text-[#B38A4A]">View All</a>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($relatedProducts as $rel): ?>
          <?= view('frontend/partials/product_card', ['product' => $rel, 'settings' => $settings]) ?>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  var productImages = <?= json_encode($lbItems, JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  var selectedIdx = 0;

  function selectProductImage(idx) {
    if (!productImages[idx]) return;
    selectedIdx = idx;
    var mainImg = document.getElementById('pd-main-image');
    var caption = document.getElementById('pd-main-caption');
    if (mainImg) mainImg.src = productImages[idx].url;
    if (caption) caption.textContent = productImages[idx].caption || '';
    document.querySelectorAll('.pd-thumb').forEach(function (el, i) {
      el.classList.toggle('border-[#493324]', i === idx);
      el.classList.toggle('shadow-sm', i === idx);
      el.classList.toggle('border-transparent', i !== idx);
      el.classList.toggle('opacity-70', i !== idx);
    });
  }

  function openProductLightbox() {
    window.openLightbox(productImages, selectedIdx);
  }
</script>
<?= $this->endSection() ?>
