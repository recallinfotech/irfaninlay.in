<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-[#FAF7F0] py-16 lg:py-20">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <p class="text-xs font-medium tracking-widest uppercase text-[#C48F23] mb-3">Legal Information</p>
    <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#0E4D2B] mb-4">Terms &amp; Conditions</h1>
    <p class="text-xs text-[#4B564D] mb-10 pb-6 border-b border-[#0E4D2B]/12">
      Last updated: <?= date('F Y') ?> · <?= esc($settings['brand_name']) ?>
    </p>
    <div class="space-y-8 text-sm sm:text-base text-[#1B241E] leading-relaxed">
      <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-[#0E4D2B]">1. Catalogue &amp; Enquiries</h2>
        <p class="text-[#4B564D]">
          This website serves as a curated digital product showcase for <?= esc($settings['brand_name']) ?>. Indicative
          prices listed across the catalogue are for standard dimensions and finishes; confirmed quotations, bulk trade
          pricing, and freight charges are finalized directly via WhatsApp or email consultation.
        </p>
      </section>
      <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-[#0E4D2B]">2. Natural Variations in Handcrafted Works</h2>
        <p class="text-[#4B564D]">
          Because every item is shaped and finished by hand using natural timber, Makrana marble, semi-precious stones,
          and cast brass, slight variations in grain pattern, veining, and hand-chiseled texture are inherent hallmarks
          of authentic craftsmanship.
        </p>
      </section>
      <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-[#0E4D2B]">3. Custom &amp; Bulk Commissions</h2>
        <p class="text-[#4B564D]">
          Custom-sized pieces and bespoke corporate or hospitality commissions enter production only after written approval
          of dimensions, finish samples, and lead-time schedules.
        </p>
      </section>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
