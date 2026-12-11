<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-[#FAF8F3] min-h-[70vh] flex items-center justify-center px-4 sm:px-6 py-20">
  <div class="max-w-lg w-full text-center space-y-5">
    <p class="font-serif text-6xl sm:text-7xl font-semibold text-[#B38A4A] tabular-nums">404</p>
    <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#493324]">Page Not Found</h1>
    <p class="text-base text-[#5C534A] leading-relaxed">
      The page you are looking for may have been moved or renamed. Return to our showcase or explore the handcrafted
      catalogue below.
    </p>
    <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
      <a href="<?= base_url('/') ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A] transition-colors">
        <span>Back to Home</span>
      </a>
      <a href="<?= site_url('products') ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-[#493324]/25 text-[#493324] text-sm font-medium hover:bg-[#E9DDC9]/45 transition-colors">
        <span>Browse Products</span>
      </a>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
