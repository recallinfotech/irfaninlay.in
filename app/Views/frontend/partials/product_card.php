<?php
/** @var array $product */
/** @var array $settings */
$brandName   = $settings['brand_name'] ?? 'Irfan Handicrafts';
$whatsappNum = $settings['whatsapp_number'] ?? '919720658144';
$imageUrl    = asset_url($product['primary_image'] ?? '');
$detailUrl   = site_url('products/' . $product['slug']);
?>
<article class="group flex flex-col bg-white rounded-xl overflow-hidden border border-[#0E4D2B]/10 shadow-[0_6px_24px_-14px_rgba(14,77,43,0.16)] hover:-translate-y-0.5 hover:shadow-[0_14px_32px_-14px_rgba(14,77,43,0.22)] transition-all duration-200">
  <a href="<?= esc($detailUrl) ?>" class="block relative aspect-[4/3] bg-[#EFE7D4]/40 overflow-hidden">
    <img
      src="<?= esc($imageUrl) ?>"
      alt="<?= esc($product['name']) ?>"
      loading="lazy"
      class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]"
    />
  </a>

  <div class="flex-1 flex flex-col p-5">
    <div class="flex items-center gap-2 text-xs text-[#4B564D] mb-2 truncate">
      <span class="truncate"><?= esc($product['category_name'] ?? '') ?></span>
      <span aria-hidden="true">·</span>
      <span class="tabular-nums shrink-0"><?= esc($product['dimensions']) ?></span>
    </div>

    <a href="<?= esc($detailUrl) ?>" class="block mb-2">
      <h3 class="font-serif text-lg font-semibold leading-snug text-[#1B241E] group-hover:text-[#0E4D2B] transition-colors line-clamp-2">
        <?= esc($product['name']) ?>
      </h3>
    </a>

    <p class="text-sm text-[#4B564D] leading-relaxed line-clamp-2 mb-4">
      <?= esc($product['short_description']) ?>
    </p>

    <div class="mt-auto mb-4 flex items-baseline justify-between gap-2 text-sm">
      <span class="font-semibold text-[#0E4D2B] tabular-nums"><?= esc($product['price_display']) ?></span>
      <span class="text-xs text-[#4B564D] shrink-0">Approx.</span>
    </div>

    <div class="pt-4 border-t border-[#0E4D2B]/10 flex items-center gap-2.5">
      <a
        href="<?= esc($detailUrl) ?>"
        class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-lg border border-[#0E4D2B]/20 text-[#0E4D2B] text-xs font-medium hover:bg-[#EFE7D4]/45 transition-colors whitespace-nowrap"
      >
        <span>View Details</span>
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
      </a>

      <a
        href="<?= esc(whatsapp_product_url($whatsappNum, $product['name'], $product['sku'], $brandName)) ?>"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Enquire on WhatsApp about <?= esc($product['name']) ?>"
        class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-lg bg-[#0E4D2B] text-[#FAF7F0] text-xs font-medium hover:bg-[#0A391F] transition-colors whitespace-nowrap"
      >
        <svg class="w-3.5 h-3.5 text-[#EFE7D4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
        <span>WhatsApp</span>
      </a>
    </div>
  </div>
</article>
