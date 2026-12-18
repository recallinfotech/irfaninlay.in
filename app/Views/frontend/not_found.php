<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-[#FAF7F0] min-h-[70vh] flex items-center justify-center px-4 sm:px-6 py-20">
  <div class="max-w-lg w-full text-center space-y-5">
    <p class="font-serif text-6xl sm:text-7xl font-semibold text-[#C48F23] tabular-nums">404</p>
    <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#0E4D2B]">Page Not Found</h1>
    <p class="text-base text-[#4B564D] leading-relaxed">
      The page you are looking for may have been moved or renamed. Return to our showcase or explore the handcrafted
      catalogue below.
    </p>
    <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
      <a href="<?= base_url('/') ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-[#0E4D2B] text-[#FAF7F0] text-sm font-medium hover:bg-[#0A391F] transition-colors">
        <span>Back to Home</span>
      </a>
      <a href="<?= site_url('products') ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-[#0E4D2B]/25 text-[#0E4D2B] text-sm font-medium hover:bg-[#EFE7D4]/45 transition-colors">
        <span>Browse Products</span>
      </a>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
