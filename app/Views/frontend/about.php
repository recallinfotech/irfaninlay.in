<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-[#FAF8F3]">
  <section class="bg-[#E9DDC9]/45 border-b border-[#493324]/10 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-3xl">
        <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-3">About <?= esc($settings['brand_name']) ?></p>
        <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-[#493324] mb-5">
          Preserving Heritage Craft for Contemporary Spaces
        </h1>
        <p class="text-base sm:text-lg text-[#5C534A] leading-relaxed">
          For over three decades, <?= esc($settings['brand_name']) ?> has partnered with master woodcarvers,
          stone-inlay artisans, and metalworkers to bring museum-calibre handmade creations to homes, galleries,
          and boutique hospitality interiors worldwide.
        </p>
      </div>
    </div>
  </section>

  <section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-stretch">
        <div class="lg:col-span-6">
          <div class="rounded-xl overflow-hidden bg-[#E9DDC9]/40 h-full min-h-[340px]">
            <img src="<?= esc(asset_url('assets/images/artisan_workshop_craft_1794927491882.jpg')) ?>" alt="Master woodcarver chiseling intricate botanical relief in seasoned timber" class="w-full h-full object-cover" />
          </div>
        </div>
        <div class="lg:col-span-6 flex flex-col justify-center space-y-6">
          <div>
            <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">Our Story</p>
            <h2 class="font-serif text-3xl font-semibold text-[#493324] mb-4">Rooted in Guild Mastery Since 1989</h2>
            <p class="text-base text-[#5C534A] leading-relaxed mb-4">
              What began as a modest family atelier dedicated to traditional Moradabad brass engraving and Saharanpur
              woodcarving has grown into a multidisciplinary craft house uniting over 120 seasoned artisans—including
              Agra Pietra Dura masters crafting bespoke marble inlay flooring.
            </p>
            <p class="text-base text-[#5C534A] leading-relaxed">
              As modern residences and hotels replace ordinary floor tiles with custom inlaid Makrana marble medallions
              and brass-lined borders, <?= esc($settings['brand_name']) ?> keeps every stage—from timber seasoning and
              stone lapidary cutting to hand-chiseled finishing—within trusted artisan lineages.
            </p>
          </div>
          <div class="pt-4 border-t border-[#493324]/12 grid grid-cols-2 gap-6">
            <div>
              <p class="font-serif text-2xl font-semibold text-[#493324] tabular-nums">1989</p>
              <p class="text-xs text-[#5C534A] mt-1">Founded Craft Atelier</p>
            </div>
            <div>
              <p class="font-serif text-2xl font-semibold text-[#493324] tabular-nums">7 Disciplines</p>
              <p class="text-xs text-[#5C534A] mt-1">Flooring, Wood, Marble &amp; Brass</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16 lg:py-24 bg-[#E9DDC9]/35 border-y border-[#493324]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-stretch">
        <div class="lg:col-span-6 flex flex-col justify-center space-y-6 order-2 lg:order-1">
          <div>
            <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">Our Craftsmanship</p>
            <h2 class="font-serif text-3xl font-semibold text-[#493324] mb-4">Tactile Materials, Unhurried Precision</h2>
            <p class="text-base text-[#5C534A] leading-relaxed mb-4">
              Each piece begins with honest raw materials: kiln-seasoned Indian Sheesham and Himalayan walnut,
              translucent white Makrana marble, genuine semi-precious lapis lazuli and malachite, and heavy sand-cast solid brass.
            </p>
            <p class="text-base text-[#5C534A] leading-relaxed">
              Tools change little across generations—hand gouges, bow drills, chasing hammers, and beeswax buffs allow our
              craftspeople to preserve organic warmth and razor-crisp geometric symmetry.
            </p>
          </div>
          <div class="flex flex-wrap gap-4 pt-2">
            <a href="<?= site_url('products') ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A] transition-colors">
              <span>Explore Collection</span>
            </a>
            <a href="<?= site_url('gallery') ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg border border-[#493324]/25 text-[#493324] text-sm font-medium hover:bg-white/60 transition-colors">
              <span>View Craft Gallery</span>
            </a>
          </div>
        </div>
        <div class="lg:col-span-6 order-1 lg:order-2">
          <div class="rounded-xl overflow-hidden bg-[#E9DDC9]/40 h-full min-h-[340px]">
            <img src="<?= esc(asset_url('assets/images/hero_irfan_handicrafts_1794927491131.jpg')) ?>" alt="Irfan Handicrafts showroom showcasing finished marble, rosewood, and brass works" class="w-full h-full object-cover" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white rounded-xl p-8 border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.12)]">
          <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">01 · Purpose</p>
          <h2 class="font-serif text-2xl font-semibold text-[#493324] mb-4">Our Mission</h2>
          <p class="text-sm text-[#5C534A] leading-relaxed">
            To sustain classical artisanal livelihoods while making authentic, heirloom-grade Indian handicrafts accessible
            to discerning homeowners, interior architects, and collectors through transparent direct enquiry.
          </p>
        </div>
        <div class="bg-white rounded-xl p-8 border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.12)]">
          <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">02 · Horizon</p>
          <h2 class="font-serif text-2xl font-semibold text-[#493324] mb-4">Our Vision</h2>
          <p class="text-sm text-[#5C534A] leading-relaxed">
            To be recognized globally as a benchmark house for refined wood, stone, and metal craftsmanship—where timeless
            heritage motifs evolve gracefully alongside modern architectural aesthetics.
          </p>
        </div>
        <div class="bg-[#493324] text-[#FAF8F3] rounded-xl p-8">
          <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-2">03 · Guarantee</p>
          <h2 class="font-serif text-2xl font-semibold text-[#FAF8F3] mb-4">Quality Commitment</h2>
          <ul class="space-y-3 text-sm text-[#E9DDC9]/90">
            <li class="flex items-start gap-2.5"><span class="text-[#B38A4A]">✓</span><span>Kiln-seasoned certified hardwoods</span></li>
            <li class="flex items-start gap-2.5"><span class="text-[#B38A4A]">✓</span><span>Authentic Makrana marble &amp; semi-precious inlay</span></li>
            <li class="flex items-start gap-2.5"><span class="text-[#B38A4A]">✓</span><span>Multi-point hand inspection &amp; export crating</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <?= view('frontend/partials/contact_cta_banner', ['settings' => $settings]) ?>
</div>
<?= $this->endSection() ?>
