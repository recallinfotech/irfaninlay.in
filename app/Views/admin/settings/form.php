<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-xl border border-[#493324]/10 p-6 lg:p-8 max-w-4xl">
  <form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data" class="space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Settings Profile Name</label>
        <input type="text" name="setting_name" value="<?= esc(old('setting_name', $item['setting_name'] ?? 'Default Storefront Settings')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Brand Name *</label>
        <input type="text" name="brand_name" required value="<?= esc(old('brand_name', $item['brand_name'] ?? 'Irfan Handicrafts')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div class="rounded-xl border border-[#493324]/15 bg-[#FAF8F3]/60 p-4 space-y-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
          <h3 class="font-serif text-base font-semibold text-[#493324]">Website Logo</h3>
          <p class="text-xs text-[#5C534A]">Upload a PNG, SVG, WebP, or JPG logo. If empty, the Brand Name wordmark is shown.</p>
        </div>
        <?php if (! empty($item['logo'])): ?>
        <label class="inline-flex items-center gap-2 text-xs text-red-700 font-medium cursor-pointer">
          <input type="checkbox" name="remove_logo" value="1" class="accent-red-700" />
          <span>Remove Current Logo</span>
        </label>
        <?php endif; ?>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center">
        <div>
          <label class="block text-xs font-medium text-[#493324] mb-1.5">Upload Logo Image</label>
          <input type="file" name="logo_file" accept="image/*,.svg" class="w-full text-xs" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[#493324] mb-1.5">Or Existing Logo Path</label>
          <input type="text" name="logo" value="<?= esc(old('logo', $item['logo'] ?? '')) ?>" placeholder="uploads/logos/..." class="w-full rounded-lg border border-[#493324]/20 bg-white px-4 py-2.5 text-sm" />
        </div>
      </div>

      <?php if (! empty($item['logo'])): ?>
      <div class="flex items-center gap-4 pt-1">
        <div class="p-3 rounded-lg bg-white border border-[#493324]/10">
          <img src="<?= esc(asset_url($item['logo'])) ?>" alt="Current logo preview (light)" class="h-12 w-auto object-contain" />
        </div>
        <div class="p-3 rounded-lg bg-[#493324]">
          <img src="<?= esc(asset_url($item['logo'])) ?>" alt="Current logo preview (dark)" class="h-12 w-auto object-contain" />
        </div>
      </div>
      <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Tagline</label>
        <input type="text" name="tagline" value="<?= esc(old('tagline', $item['tagline'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Canonical Site URL</label>
        <input type="url" name="site_url" value="<?= esc(old('site_url', $item['site_url'] ?? 'https://irfanhandicrafts.com')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">WhatsApp Number (digits w/ country code) *</label>
        <input type="text" name="whatsapp_number" required value="<?= esc(old('whatsapp_number', $item['whatsapp_number'] ?? '919876543210')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Display Phone</label>
        <input type="text" name="phone_display" value="<?= esc(old('phone_display', $item['phone_display'] ?? '+91 98765 43210')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Contact Email *</label>
        <input type="email" name="email" required value="<?= esc(old('email', $item['email'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Address Line 1</label>
        <input type="text" name="address_line1" value="<?= esc(old('address_line1', $item['address_line1'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Address Line 2</label>
        <input type="text" name="address_line2" value="<?= esc(old('address_line2', $item['address_line2'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">City, State &amp; PIN</label>
        <input type="text" name="city_state_pin" value="<?= esc(old('city_state_pin', $item['city_state_pin'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Country &amp; Workshop Hours</label>
        <div class="grid grid-cols-2 gap-3">
          <input type="text" name="country" value="<?= esc(old('country', $item['country'] ?? 'India')) ?>" placeholder="India" class="rounded-lg border border-[#493324]/20 px-3 py-2.5 text-sm" />
          <input type="text" name="workshop_hours" value="<?= esc(old('workshop_hours', $item['workshop_hours'] ?? '')) ?>" placeholder="Mon–Sat 10AM–7PM" class="rounded-lg border border-[#493324]/20 px-3 py-2.5 text-sm" />
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Map Embed URL</label>
        <input type="text" name="google_maps_embed_url" value="<?= esc(old('google_maps_embed_url', $item['google_maps_embed_url'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Google Maps External Link</label>
        <input type="text" name="google_maps_link" value="<?= esc(old('google_maps_link', $item['google_maps_link'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Instagram URL</label>
        <input type="text" name="instagram_url" value="<?= esc(old('instagram_url', $item['instagram_url'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-3 py-2 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Facebook URL</label>
        <input type="text" name="facebook_url" value="<?= esc(old('facebook_url', $item['facebook_url'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-3 py-2 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Pinterest URL</label>
        <input type="text" name="pinterest_url" value="<?= esc(old('pinterest_url', $item['pinterest_url'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-3 py-2 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">LinkedIn URL</label>
        <input type="text" name="linkedin_url" value="<?= esc(old('linkedin_url', $item['linkedin_url'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-3 py-2 text-sm" />
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Footer About Copy</label>
      <textarea name="footer_about" rows="2" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('footer_about', $item['footer_about'] ?? '')) ?></textarea>
    </div>

    <div class="pt-3 border-t border-[#493324]/10 space-y-4">
      <h3 class="font-serif text-base font-semibold text-[#493324]">Default SEO Settings</h3>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Default Meta Title</label>
        <input type="text" name="meta_title" value="<?= esc(old('meta_title', $item['meta_title'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Default Meta Description</label>
        <textarea name="meta_description" rows="2" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('meta_description', $item['meta_description'] ?? '')) ?></textarea>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
          <label class="block text-xs font-medium text-[#493324] mb-1.5">Upload Default OG Image</label>
          <input type="file" name="default_og_image_file" accept="image/*" class="w-full text-xs" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[#493324] mb-1.5">Or Default OG Image Path</label>
          <input type="text" name="default_og_image" value="<?= esc(old('default_og_image', $item['default_og_image'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
        </div>
      </div>
    </div>

    <label class="flex items-center gap-2 text-sm">
      <input type="checkbox" name="is_active" value="1" <?= old('is_active', $item['is_active'] ?? 1) ? 'checked' : '' ?> class="accent-[#493324]" />
      <span>Set as Active Website Settings</span>
    </label>

    <div class="pt-4 flex items-center gap-3">
      <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A]">Save Settings</button>
      <a href="<?= site_url('admin/settings') ?>" class="px-5 py-2.5 rounded-lg border border-[#493324]/20 text-sm text-[#493324]">Cancel</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
