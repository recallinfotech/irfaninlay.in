<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-24 text-center">
  <p class="text-xs font-medium tracking-widest uppercase text-[#C48F23] mb-3">Catalogue Notice</p>
  <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#0E4D2B] mb-4">Handcrafted Piece Not Found</h1>
  <p class="text-base text-[#4B564D] mb-8">
    The creation you are looking for may have moved or is currently commissioned on request.
  </p>
  <a href="<?= site_url('products') ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-[#0E4D2B] text-[#FAF7F0] text-sm font-medium hover:bg-[#0A391F] transition-colors">
    <span>Return to Catalogue</span>
  </a>
</div>
<?= $this->endSection() ?>
