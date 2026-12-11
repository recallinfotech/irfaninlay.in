<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-[#FAF8F3] py-16 lg:py-20">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-3">Legal Information</p>
    <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#493324] mb-4">Terms &amp; Conditions</h1>
    <p class="text-xs text-[#5C534A] mb-10 pb-6 border-b border-[#493324]/12">
      Last updated: <?= date('F Y') ?> · <?= esc($settings['brand_name']) ?>
    </p>
    <div class="space-y-8 text-sm sm:text-base text-[#292521] leading-relaxed">
      <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-[#493324]">1. Catalogue &amp; Enquiries</h2>
        <p class="text-[#5C534A]">
          This website serves as a curated digital product showcase for <?= esc($settings['brand_name']) ?>. Indicative
          prices listed across the catalogue are for standard dimensions and finishes; confirmed quotations, bulk trade
          pricing, and freight charges are finalized directly via WhatsApp or email consultation.
        </p>
      </section>
      <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-[#493324]">2. Natural Variations in Handcrafted Works</h2>
        <p class="text-[#5C534A]">
          Because every item is shaped and finished by hand using natural timber, Makrana marble, semi-precious stones,
          and cast brass, slight variations in grain pattern, veining, and hand-chiseled texture are inherent hallmarks
          of authentic craftsmanship.
        </p>
      </section>
      <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-[#493324]">3. Custom &amp; Bulk Commissions</h2>
        <p class="text-[#5C534A]">
          Custom-sized pieces and bespoke corporate or hospitality commissions enter production only after written approval
          of dimensions, finish samples, and lead-time schedules.
        </p>
      </section>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
