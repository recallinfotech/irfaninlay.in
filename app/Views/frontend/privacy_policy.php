<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-[#FAF8F3] py-16 lg:py-20">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-3">Legal Information</p>
    <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#493324] mb-4">Privacy Policy</h1>
    <p class="text-xs text-[#5C534A] mb-10 pb-6 border-b border-[#493324]/12">
      Last updated: <?= date('F Y') ?> · <?= esc($settings['brand_name']) ?>
    </p>
    <div class="space-y-8 text-sm sm:text-base text-[#292521] leading-relaxed">
      <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-[#493324]">1. Information We Collect</h2>
        <p class="text-[#5C534A]">
          When you submit an enquiry through our Contact Us form or initiate a conversation via WhatsApp, we collect only
          the contact details and project specifications you choose to share—such as your name, email address, mobile
          number, and product interest.
        </p>
      </section>
      <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-[#493324]">2. How We Use Your Details</h2>
        <p class="text-[#5C534A]">
          Your enquiry information is used exclusively to respond to product pricing requests, prepare custom
          craftsmanship quotes, coordinate shipping logistics, and provide customer support. We never sell or distribute
          your personal data to third-party marketers.
        </p>
      </section>
      <section class="space-y-2">
        <h2 class="font-serif text-xl font-semibold text-[#493324]">3. Contact Regarding Privacy</h2>
        <p class="text-[#5C534A]">
          To request correction or deletion of your enquiry records, please write to us at
          <a href="mailto:<?= esc($settings['email']) ?>" class="text-[#493324] underline underline-offset-4"><?= esc($settings['email']) ?></a>.
        </p>
      </section>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
