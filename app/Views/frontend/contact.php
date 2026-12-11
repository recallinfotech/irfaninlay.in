<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<?php
$brandName        = $settings['brand_name'] ?? 'Irfan Handicrafts';
$whatsappNum      = $settings['whatsapp_number'] ?? '919876543210';
$validationErrors = session('validation_errors') ?? [];
$submitted        = session('enquiry_submitted');
?>
<div class="bg-[#FAF8F3]">
  <section class="bg-[#E9DDC9]/45 border-b border-[#493324]/10 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <p class="text-xs font-medium tracking-widest uppercase text-[#B38A4A] mb-3">Direct Consultation</p>
      <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-[#493324] mb-4">Contact <?= esc($brandName) ?></h1>
      <p class="text-base sm:text-lg text-[#5C534A] max-w-2xl leading-relaxed">
        Reach our workshop concierge for pricing, custom sizing, trade catalogues, or bulk commissions—either via our
        enquiry form or directly on WhatsApp.
      </p>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
      <div class="lg:col-span-5 space-y-8">
        <div class="bg-white rounded-xl p-7 border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.12)] space-y-6">
          <div>
            <h2 class="font-serif text-2xl font-semibold text-[#493324] mb-2">Atelier &amp; Showroom</h2>
            <p class="text-sm text-[#5C534A]">
              Visits by appointment are welcome for interior designers, trade buyers, and private collectors.
            </p>
          </div>

          <div class="space-y-4 pt-2 border-t border-[#493324]/10 text-sm">
            <div>
              <p class="font-medium text-[#292521]">Business Address</p>
              <p class="text-[#5C534A] leading-relaxed">
                <?= esc($settings['address_line1'] ?? '') ?><br />
                <?php if (! empty($settings['address_line2'])): ?>
                <?= esc($settings['address_line2']) ?><br />
                <?php endif; ?>
                <?= esc($settings['city_state_pin'] ?? '') ?>, <?= esc($settings['country'] ?? 'India') ?>
              </p>
            </div>
            <div>
              <p class="font-medium text-[#292521]">Phone</p>
              <a href="tel:<?= esc(preg_replace('/\s+/', '', $settings['phone_display'] ?? '')) ?>" class="text-[#5C534A] hover:text-[#493324] tabular-nums">
                <?= esc($settings['phone_display'] ?? '') ?>
              </a>
            </div>
            <div>
              <p class="font-medium text-[#292521]">Email</p>
              <a href="mailto:<?= esc($settings['email'] ?? '') ?>" class="text-[#5C534A] hover:text-[#493324] break-all">
                <?= esc($settings['email'] ?? '') ?>
              </a>
            </div>
            <div>
              <p class="font-medium text-[#292521]">Workshop Hours</p>
              <p class="text-[#5C534A]"><?= esc($settings['workshop_hours'] ?? '') ?></p>
            </div>
          </div>

          <div class="pt-2">
            <a
              href="<?= esc(whatsapp_general_url($whatsappNum, $brandName)) ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A] transition-colors"
            >
              <span>Chat Directly on WhatsApp</span>
            </a>
          </div>
        </div>

        <?php if (! empty($settings['google_maps_embed_url'])): ?>
        <div class="bg-white rounded-xl overflow-hidden border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.12)]">
          <div class="aspect-[16/10] bg-[#E9DDC9]/40 relative">
            <iframe title="<?= esc($brandName) ?> Location Map" src="<?= esc($settings['google_maps_embed_url']) ?>" loading="lazy" class="w-full h-full border-0"></iframe>
          </div>
          <div class="px-5 py-3.5 flex items-center justify-between gap-4 border-t border-[#493324]/10 text-xs">
            <span class="text-[#5C534A]"><?= esc($settings['city_state_pin'] ?? '') ?></span>
            <?php if (! empty($settings['google_maps_link'])): ?>
            <a href="<?= esc($settings['google_maps_link']) ?>" target="_blank" rel="noopener noreferrer" class="font-medium text-[#493324] hover:text-[#B38A4A] underline underline-offset-4">
              Open in Google Maps
            </a>
            <?php endif; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <div class="lg:col-span-7">
        <div class="bg-white rounded-xl p-7 sm:p-10 border border-[#493324]/10 shadow-[0_6px_24px_-14px_rgba(73,51,36,0.12)]">
          <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#493324] mb-2">Send an Enquiry</h2>
          <p class="text-sm text-[#5C534A] mb-8">
            Complete the form below and our craft specialists will respond within one business day.
          </p>

          <?php if ($submitted): ?>
          <div class="mb-8 rounded-xl bg-[#E9DDC9]/55 border border-[#B38A4A]/40 p-5 space-y-3">
            <div>
              <p class="font-serif text-lg font-semibold text-[#493324]">
                Enquiry Received (<?= esc($submitted['reference_code']) ?>)
              </p>
              <p class="text-sm text-[#292521] mt-1">
                Thank you, <?= esc($submitted['name']) ?>. Your enquiry regarding “<?= esc($submitted['subject']) ?>”
                has been saved in our system.
              </p>
            </div>
            <div>
              <a
                href="<?= esc(whatsapp_url($whatsappNum, "Hello {$brandName}, I just submitted an enquiry ({$submitted['reference_code']}) regarding \"{$submitted['subject']}\". My name is {$submitted['name']}.")) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#493324] text-[#FAF8F3] text-xs font-medium hover:bg-[#38261A] transition-colors"
              >
                <span>Also Share on WhatsApp for Faster Reply</span>
              </a>
            </div>
          </div>
          <?php endif; ?>

          <form method="post" action="<?= site_url('contact') ?>" class="space-y-5">
            <?= csrf_field() ?>
            <input type="hidden" name="product_slug" value="<?= esc(old('product_slug', $prefillProduct ?? '')) ?>" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label for="contact-name" class="block text-xs font-medium text-[#493324] mb-1.5">Full Name <span class="text-[#B38A4A]">*</span></label>
                <input id="contact-name" name="name" type="text" value="<?= esc(old('name', '')) ?>" placeholder="Aarav Mehta" required class="w-full rounded-lg border border-[#493324]/20 bg-[#FAF8F3]/60 px-4 py-2.5 text-sm text-[#292521] focus:outline-none focus:bg-white focus:border-[#B38A4A]" />
                <?php if (! empty($validationErrors['name'])): ?><p class="mt-1 text-xs text-red-700"><?= esc($validationErrors['name']) ?></p><?php endif; ?>
              </div>

              <div>
                <label for="contact-email" class="block text-xs font-medium text-[#493324] mb-1.5">Email Address <span class="text-[#B38A4A]">*</span></label>
                <input id="contact-email" name="email" type="email" value="<?= esc(old('email', '')) ?>" placeholder="aarav@studio.com" required class="w-full rounded-lg border border-[#493324]/20 bg-[#FAF8F3]/60 px-4 py-2.5 text-sm text-[#292521] focus:outline-none focus:bg-white focus:border-[#B38A4A]" />
                <?php if (! empty($validationErrors['email'])): ?><p class="mt-1 text-xs text-red-700"><?= esc($validationErrors['email']) ?></p><?php endif; ?>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label for="contact-mobile" class="block text-xs font-medium text-[#493324] mb-1.5">Mobile Number <span class="text-[#B38A4A]">*</span></label>
                <input id="contact-mobile" name="mobile" type="tel" value="<?= esc(old('mobile', '')) ?>" placeholder="+91 98765 43210" required class="w-full rounded-lg border border-[#493324]/20 bg-[#FAF8F3]/60 px-4 py-2.5 text-sm text-[#292521] focus:outline-none focus:bg-white focus:border-[#B38A4A]" />
                <?php if (! empty($validationErrors['mobile'])): ?><p class="mt-1 text-xs text-red-700"><?= esc($validationErrors['mobile']) ?></p><?php endif; ?>
              </div>

              <div>
                <label for="contact-subject" class="block text-xs font-medium text-[#493324] mb-1.5">Subject <span class="text-[#B38A4A]">*</span></label>
                <input id="contact-subject" name="subject" type="text" value="<?= esc(old('subject', $prefillSubject ?? '')) ?>" placeholder="Custom Wall Medallion / Bulk Order" required class="w-full rounded-lg border border-[#493324]/20 bg-[#FAF8F3]/60 px-4 py-2.5 text-sm text-[#292521] focus:outline-none focus:bg-white focus:border-[#B38A4A]" />
                <?php if (! empty($validationErrors['subject'])): ?><p class="mt-1 text-xs text-red-700"><?= esc($validationErrors['subject']) ?></p><?php endif; ?>
              </div>
            </div>

            <div>
              <label for="contact-message" class="block text-xs font-medium text-[#493324] mb-1.5">Message &amp; Specifications <span class="text-[#B38A4A]">*</span></label>
              <textarea id="contact-message" name="message" rows="5" required placeholder="Share product names, preferred dimensions, quantity, or delivery city..." class="w-full rounded-lg border border-[#493324]/20 bg-[#FAF8F3]/60 px-4 py-3 text-sm text-[#292521] focus:outline-none focus:bg-white focus:border-[#B38A4A]"><?= esc(old('message', '')) ?></textarea>
              <?php if (! empty($validationErrors['message'])): ?><p class="mt-1 text-xs text-red-700"><?= esc($validationErrors['message']) ?></p><?php endif; ?>
            </div>

            <button type="submit" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A] transition-colors">
              <span>Submit Enquiry</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
<?= $this->endSection() ?>
