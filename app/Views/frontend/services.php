<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<?php
$brandName   = $settings['brand_name'] ?? 'Irfan Handicrafts';
$whatsappNum = $settings['whatsapp_number'] ?? '919720658144';
?>
<div class="bg-[#FAF7F0]">
  <section class="bg-[#EFE7D4]/45 border-b border-[#0E4D2B]/10 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-3xl">
        <p class="text-xs font-medium tracking-widest uppercase text-[#C48F23] mb-3">Artisanal Capabilities</p>
        <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-[#0E4D2B] mb-5">
          Bespoke Manufacturing &amp; Decorative Solutions
        </h1>
        <p class="text-base sm:text-lg text-[#4B564D] leading-relaxed">
          From single heirloom commissions to hospitality-scale bulk manufacturing, <?= esc($brandName) ?> provides
          end-to-end artisan execution with direct WhatsApp consultation.
        </p>
      </div>
    </div>
  </section>

  <section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
      <?php foreach ($services as $index => $service): ?>
      <article class="bg-white rounded-xl p-7 sm:p-9 border border-[#0E4D2B]/10 shadow-[0_6px_24px_-14px_rgba(14,77,43,0.12)] grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5 space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-lg bg-[#EFE7D4]/75 text-[#0E4D2B] flex items-center justify-center shrink-0">
              <?= service_icon_svg($service['icon_name'] ?? 'Hammer', 'w-5 h-5') ?>
            </div>
            <span class="text-xs font-medium text-[#4B564D] tabular-nums">
              0<?= $index + 1 ?> · Turnaround: <?= esc($service['turnaround']) ?>
            </span>
          </div>
          <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0E4D2B]"><?= esc($service['title']) ?></h2>
          <p class="text-sm font-medium text-[#1B241E]"><?= esc($service['summary']) ?></p>
        </div>

        <div class="lg:col-span-7 space-y-6 lg:pl-6 lg:border-l lg:border-[#0E4D2B]/10">
          <p class="text-base text-[#4B564D] leading-relaxed"><?= esc($service['description']) ?></p>

          <?php if (! empty($service['deliverables_list'])): ?>
          <div>
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0E4D2B] mb-3">Included Scope</h3>
            <ul class="space-y-2.5 text-sm text-[#1B241E]">
              <?php foreach ($service['deliverables_list'] as $item): ?>
              <li class="flex items-start gap-2.5">
                <span class="text-[#C48F23] font-bold">✓</span>
                <span><?= esc($item) ?></span>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endif; ?>

          <div class="pt-2 flex flex-wrap items-center gap-3">
            <a
              href="<?= esc(whatsapp_service_url($whatsappNum, $service['title'], $brandName)) ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#0E4D2B] text-[#FAF7F0] text-xs font-medium hover:bg-[#0A391F] transition-colors"
            >
              <span>Enquire via WhatsApp</span>
            </a>
            <a
              href="<?= site_url('contact') . '?subject=' . urlencode($service['title']) ?>"
              class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-[#0E4D2B]/25 text-[#0E4D2B] text-xs font-medium hover:bg-[#EFE7D4]/40 transition-colors"
            >
              <span>Send Brief</span>
            </a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <?= view('frontend/partials/contact_cta_banner', ['settings' => $settings]) ?>
</div>
<?= $this->endSection() ?>
