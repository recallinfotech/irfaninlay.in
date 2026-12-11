<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<?php
$brandName   = $settings['brand_name'] ?? 'Irfan Handicrafts';
$whatsappNum = $settings['whatsapp_number'] ?? '919876543210';
?>
<div class="bg-[#FAF8F3]">
  <section class="bg-[#E9DDC9]/45 border-b border-[#493324]/10 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-3xl">
        <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-3">Artisanal Capabilities</p>
        <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-[#493324] mb-5">
          Bespoke Manufacturing &amp; Decorative Solutions
        </h1>
        <p class="text-base sm:text-lg text-[#5C534A] leading-relaxed">
          From single heirloom commissions to hospitality-scale bulk manufacturing, <?= esc($brandName) ?> provides
          end-to-end artisan execution with direct WhatsApp consultation.
        </p>
      </div>
    </div>
  </section>

  <section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
      <?php foreach ($services as $index => $service): ?>
      <article class="bg-white rounded-xl p-7 sm:p-9 border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.12)] grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5 space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-lg bg-[#E9DDC9]/75 text-[#493324] flex items-center justify-center shrink-0">
              <?= service_icon_svg($service['icon_name'] ?? 'Hammer', 'w-5 h-5') ?>
            </div>
            <span class="text-xs font-medium text-[#5C534A] tabular-nums">
              0<?= $index + 1 ?> · Turnaround: <?= esc($service['turnaround']) ?>
            </span>
          </div>
          <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#493324]"><?= esc($service['title']) ?></h2>
          <p class="text-sm font-medium text-[#292521]"><?= esc($service['summary']) ?></p>
        </div>

        <div class="lg:col-span-7 space-y-6 lg:pl-6 lg:border-l lg:border-[#493324]/10">
          <p class="text-base text-[#5C534A] leading-relaxed"><?= esc($service['description']) ?></p>

          <?php if (! empty($service['deliverables_list'])): ?>
          <div>
            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#493324] mb-3">Included Scope</h3>
            <ul class="space-y-2.5 text-sm text-[#292521]">
              <?php foreach ($service['deliverables_list'] as $item): ?>
              <li class="flex items-start gap-2.5">
                <span class="text-[#B38A4A] font-bold">✓</span>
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
              class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-xs font-medium hover:bg-[#38261A] transition-colors"
            >
              <span>Enquire via WhatsApp</span>
            </a>
            <a
              href="<?= site_url('contact') . '?subject=' . urlencode($service['title']) ?>"
              class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-[#493324]/25 text-[#493324] text-xs font-medium hover:bg-[#E9DDC9]/40 transition-colors"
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
