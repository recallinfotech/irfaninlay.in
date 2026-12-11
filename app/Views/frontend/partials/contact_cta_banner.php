<?php
/** @var array $settings */
$brandName   = $settings['brand_name'] ?? 'Irfan Handicrafts';
$whatsappNum = $settings['whatsapp_number'] ?? '919876543210';
?>
<section class="py-16 lg:py-20 bg-[#E9DDC9]/55 border-t border-[#493324]/10">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-3">
      Bespoke Commissions &amp; Trade Enquiries
    </p>
    <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#493324] mb-4">
      Looking for Something Special?
    </h2>
    <p class="text-base text-[#5C534A] max-w-2xl mx-auto leading-relaxed mb-8">
      Share your room dimensions, material preferences, or hospitality bulk requirements with our
      master craft guild directly on WhatsApp for tailored recommendations and pricing.
    </p>
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
      <a
        href="<?= esc(whatsapp_general_url($whatsappNum, $brandName)) ?>"
        target="_blank"
        rel="noopener noreferrer"
        class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A] transition-colors whitespace-nowrap"
      >
        <svg class="w-4 h-4 text-[#E9DDC9]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
        <span>Enquire on WhatsApp</span>
      </a>
      <a
        href="<?= site_url('contact') ?>"
        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg border border-[#493324]/25 text-[#493324] text-sm font-medium hover:bg-white/60 transition-colors whitespace-nowrap"
      >
        <span>Send Project Brief</span>
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>
