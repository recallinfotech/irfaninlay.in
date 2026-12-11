<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<?php
$pricePresets = [
    ['id' => 'all', 'label' => 'All Price Ranges'],
    ['id' => 'under-15k', 'label' => 'Under ₹15,000'],
    ['id' => '15k-30k', 'label' => '₹15,000 – ₹30,000'],
    ['id' => 'above-30k', 'label' => 'Above ₹30,000'],
];
$maxSliderVal = $filters['max_price'] !== '' ? (int) $filters['max_price'] : $priceBounds['max'];
$buildPageUrl = static function (int $targetPage) use ($filters) {
    $q = [];
    if ($filters['category'] !== 'all') $q['category'] = $filters['category'];
    if ($filters['search'] !== '') $q['q'] = $filters['search'];
    if ($filters['price_preset'] !== 'all') $q['price_preset'] = $filters['price_preset'];
    if ($filters['max_price'] !== '') $q['max_price'] = $filters['max_price'];
    if ($filters['material'] !== 'all') $q['material'] = $filters['material'];
    if ($filters['finish'] !== 'all') $q['finish'] = $filters['finish'];
    if ($filters['customizable']) $q['customizable'] = '1';
    if ($filters['sort'] !== 'latest') $q['sort'] = $filters['sort'];
    if ($targetPage > 1) $q['page'] = $targetPage;
    return site_url('products') . ($q ? '?' . http_build_query($q) : '');
};
?>
<div class="bg-[#FAF8F3] min-h-screen">
  <section class="bg-[#E9DDC9]/45 border-b border-[#493324]/10 py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">Handcrafted Catalogue</p>
      <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-semibold text-[#493324] mb-3">
        <?= esc($activeCategory['name'] ?? 'Artisanal Product Collection') ?>
      </h1>
      <p class="text-base text-[#5C534A] max-w-2xl leading-relaxed">
        <?= esc($activeCategory['description'] ?? 'Explore heirloom woodwork, Pietra Dura marble inlay, and Moradabad brassware. Click any piece for detailed specifications or enquire directly via WhatsApp.') ?>
      </p>
    </div>
  </section>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
    <form method="get" action="<?= site_url('products') ?>" id="products-filter-form">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
        <!-- Left Sidebar Filters -->
        <aside class="hidden lg:block lg:col-span-3 bg-white rounded-xl p-6 border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.1)] sticky top-24 space-y-7">
          <div>
            <h3 class="font-serif text-base font-semibold text-[#493324] mb-3">Categories</h3>
            <div class="space-y-1">
              <a href="<?= site_url('products') ?>" class="block px-3 py-2 rounded-lg text-sm transition-colors <?= $filters['category'] === 'all' ? 'bg-[#493324] text-[#FAF8F3] font-medium' : 'text-[#292521] hover:bg-[#E9DDC9]/60' ?>">
                All Handicrafts
              </a>
              <?php foreach ($categories as $cat): ?>
              <a href="<?= site_url('products') . '?category=' . urlencode($cat['slug']) ?>" class="block px-3 py-2 rounded-lg text-sm transition-colors <?= $filters['category'] === $cat['slug'] ? 'bg-[#493324] text-[#FAF8F3] font-medium' : 'text-[#292521] hover:bg-[#E9DDC9]/60' ?>">
                <?= esc($cat['name']) ?>
              </a>
              <?php endforeach; ?>
            </div>
            <?php if ($filters['category'] !== 'all'): ?>
            <input type="hidden" name="category" value="<?= esc($filters['category']) ?>" />
            <?php endif; ?>
          </div>

          <div class="pt-6 border-t border-[#493324]/12">
            <h3 class="font-serif text-base font-semibold text-[#493324] mb-3">Approx. Starting Price</h3>
            <div class="space-y-2 mb-4">
              <?php foreach ($pricePresets as $preset): ?>
              <label class="flex items-center gap-2.5 text-sm text-[#292521] cursor-pointer py-0.5">
                <input type="radio" name="price_preset" value="<?= esc($preset['id']) ?>" <?= $filters['price_preset'] === $preset['id'] ? 'checked' : '' ?> onchange="this.form.submit()" class="accent-[#493324] w-4 h-4" />
                <span><?= esc($preset['label']) ?></span>
              </label>
              <?php endforeach; ?>
            </div>
            <div class="space-y-2">
              <div class="flex items-center justify-between text-xs text-[#5C534A]">
                <span>Max Budget (Approx.)</span>
                <span id="max-price-label" class="font-medium text-[#493324] tabular-nums">₹<?= number_format($maxSliderVal) ?></span>
              </div>
              <input type="range" name="max_price" min="<?= (int) $priceBounds['min'] ?>" max="<?= (int) $priceBounds['max'] ?>" step="500" value="<?= $maxSliderVal ?>" oninput="document.getElementById('max-price-label').textContent='₹'+Number(this.value).toLocaleString('en-IN')" onchange="this.form.submit()" class="w-full accent-[#493324]" />
            </div>
          </div>

          <div class="pt-6 border-t border-[#493324]/12 space-y-4">
            <h3 class="font-serif text-base font-semibold text-[#493324]">Craft Attributes</h3>
            <div>
              <label for="filter-material" class="block text-xs font-medium text-[#5C534A] mb-1.5">Material</label>
              <select id="filter-material" name="material" onchange="this.form.submit()" class="w-full rounded-lg border border-[#493324]/20 bg-[#FAF8F3] px-3 py-2 text-sm text-[#292521]">
                <option value="all">All Materials</option>
                <?php foreach ($materials as $m): ?>
                <option value="<?= esc($m) ?>" <?= $filters['material'] === $m ? 'selected' : '' ?>><?= esc($m) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="filter-finish" class="block text-xs font-medium text-[#5C534A] mb-1.5">Finish / Craft</label>
              <select id="filter-finish" name="finish" onchange="this.form.submit()" class="w-full rounded-lg border border-[#493324]/20 bg-[#FAF8F3] px-3 py-2 text-sm text-[#292521]">
                <option value="all">All Finishes</option>
                <?php foreach ($finishes as $f): ?>
                <option value="<?= esc($f) ?>" <?= $filters['finish'] === $f ? 'selected' : '' ?>><?= esc($f) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <label class="flex items-center gap-2.5 pt-1 text-sm text-[#292521] cursor-pointer">
              <input type="checkbox" name="customizable" value="1" <?= $filters['customizable'] ? 'checked' : '' ?> onchange="this.form.submit()" class="accent-[#493324] w-4 h-4 rounded" />
              <span>Customization Available</span>
            </label>
          </div>

          <div class="pt-4 border-t border-[#493324]/12">
            <a href="<?= site_url('products') ?>" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-[#493324]/25 text-xs font-medium text-[#493324] hover:bg-[#E9DDC9]/50 transition-colors">
              Reset All Filters
            </a>
          </div>
        </aside>

        <!-- Main Grid Area -->
        <div class="lg:col-span-9 space-y-6">
          <div class="bg-white rounded-xl p-4 border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.1)] flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="relative flex-1 flex items-center gap-2">
              <input
                type="search"
                name="q"
                value="<?= esc($filters['search']) ?>"
                placeholder="Search by product, SKU, material, or dimension..."
                class="w-full rounded-lg border border-[#493324]/20 bg-[#FAF8F3]/60 px-4 py-2.5 text-sm text-[#292521] placeholder:text-[#5C534A]/70 focus:outline-none focus:bg-white focus:border-[#B38A4A]"
              />
              <button type="submit" class="px-4 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-xs font-medium hover:bg-[#38261A] transition-colors whitespace-nowrap">
                Search
              </button>
            </div>

            <div class="flex items-center gap-3">
              <select name="sort" onchange="this.form.submit()" aria-label="Sort products" class="flex-1 sm:w-48 rounded-lg border border-[#493324]/20 bg-[#FAF8F3]/60 px-3 py-2.5 text-sm text-[#292521]">
                <option value="latest" <?= $filters['sort'] === 'latest' ? 'selected' : '' ?>>Sort: Latest</option>
                <option value="name-asc" <?= $filters['sort'] === 'name-asc' ? 'selected' : '' ?>>Sort: Name (A–Z)</option>
                <option value="price-asc" <?= $filters['sort'] === 'price-asc' ? 'selected' : '' ?>>Price: Low to High</option>
                <option value="price-desc" <?= $filters['sort'] === 'price-desc' ? 'selected' : '' ?>>Price: High to Low</option>
              </select>
            </div>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-[#5C534A]">
            <p class="tabular-nums">
              Showing <span class="font-semibold text-[#493324]"><?= count($result['items']) ?></span> of
              <span class="font-semibold text-[#493324]"><?= (int) $result['total'] ?></span> handcrafted pieces
            </p>
            <div class="flex flex-wrap gap-2 lg:hidden">
              <a href="<?= site_url('products') ?>" class="underline text-[#493324]">All Categories</a>
              <?php foreach ($categories as $cat): ?>
              <a href="<?= site_url('products') . '?category=' . urlencode($cat['slug']) ?>" class="px-2.5 py-1 rounded-full <?= $filters['category'] === $cat['slug'] ? 'bg-[#493324] text-[#FAF8F3]' : 'bg-[#E9DDC9]/60 text-[#493324]' ?>">
                <?= esc($cat['name']) ?>
              </a>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if (empty($result['items'])): ?>
          <div class="bg-white rounded-xl p-12 text-center border border-[#493324]/10 space-y-4">
            <p class="font-serif text-2xl font-semibold text-[#493324]">No Matching Pieces Found</p>
            <p class="text-sm text-[#5C534A] max-w-md mx-auto">
              Try broadening your search terms or clearing active filters to explore our full craft catalogue.
            </p>
            <a href="<?= site_url('products') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-xs font-medium">
              Reset Filters
            </a>
          </div>
          <?php else: ?>
          <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
            <?php foreach ($result['items'] as $product): ?>
              <?= view('frontend/partials/product_card', ['product' => $product, 'settings' => $settings]) ?>
            <?php endforeach; ?>
          </div>

          <?php if ($result['totalPages'] > 1): ?>
          <nav aria-label="Catalogue Pagination" class="pt-6 flex items-center justify-center gap-2">
            <?php for ($p = 1; $p <= $result['totalPages']; $p++): ?>
            <a
              href="<?= esc($buildPageUrl($p)) ?>"
              class="inline-flex items-center justify-center w-10 h-10 rounded-lg text-sm font-medium tabular-nums transition-colors <?= $p === $result['page'] ? 'bg-[#493324] text-[#FAF8F3]' : 'bg-white border border-[#493324]/15 text-[#493324] hover:bg-[#E9DDC9]/45' ?>"
            >
              <?= $p ?>
            </a>
            <?php endfor; ?>
          </nav>
          <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
