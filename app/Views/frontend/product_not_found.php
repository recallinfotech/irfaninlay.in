<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-24 text-center">
  <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-3">Catalogue Notice</p>
  <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#493324] mb-4">Handcrafted Piece Not Found</h1>
  <p class="text-base text-[#5C534A] mb-8">
    The creation you are looking for may have moved or is currently commissioned on request.
  </p>
  <a href="<?= site_url('products') ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A] transition-colors">
    <span>Return to Catalogue</span>
  </a>
</div>
<?= $this->endSection() ?>
