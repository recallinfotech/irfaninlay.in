<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-xl border border-[#493324]/10 p-6 lg:p-8 max-w-3xl">
  <form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data" class="space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Eyebrow Tagline</label>
        <input type="text" name="eyebrow" value="<?= esc(old('eyebrow', $banner['eyebrow'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Sort Order</label>
        <input type="number" name="sort_order" value="<?= esc(old('sort_order', $banner['sort_order'] ?? 1)) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Banner Title *</label>
      <input type="text" name="title" required value="<?= esc(old('title', $banner['title'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Subtitle / Description</label>
      <textarea name="subtitle" rows="3" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('subtitle', $banner['subtitle'] ?? '')) ?></textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Upload Banner Image</label>
        <input type="file" name="image_file" accept="image/*" class="w-full text-xs" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Or Existing Image Path</label>
        <input type="text" name="image" value="<?= esc(old('image', $banner['image'] ?? '')) ?>" placeholder="assets/images/..." class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <?php if (! empty($banner['image'])): ?>
    <div>
      <img src="<?= esc(asset_url($banner['image'])) ?>" alt="" class="h-32 rounded-lg object-cover border border-[#493324]/10" />
    </div>
    <?php endif; ?>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Image Alt Text (SEO)</label>
      <input type="text" name="image_alt" value="<?= esc(old('image_alt', $banner['image_alt'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Primary Button Text</label>
        <input type="text" name="primary_btn_text" value="<?= esc(old('primary_btn_text', $banner['primary_btn_text'] ?? 'Explore Collection')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Primary Button Link</label>
        <input type="text" name="primary_btn_link" value="<?= esc(old('primary_btn_link', $banner['primary_btn_link'] ?? '/products')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Secondary Button Text</label>
        <input type="text" name="secondary_btn_text" value="<?= esc(old('secondary_btn_text', $banner['secondary_btn_text'] ?? 'Contact Us')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Secondary Button Link</label>
        <input type="text" name="secondary_btn_link" value="<?= esc(old('secondary_btn_link', $banner['secondary_btn_link'] ?? '/contact')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <label class="flex items-center gap-2 text-sm">
      <input type="checkbox" name="is_active" value="1" <?= old('is_active', $banner['is_active'] ?? 1) ? 'checked' : '' ?> class="accent-[#493324]" />
      <span>Active on Website</span>
    </label>

    <div class="pt-4 flex items-center gap-3">
      <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A]">Save Banner</button>
      <a href="<?= site_url('admin/banners') ?>" class="px-5 py-2.5 rounded-lg border border-[#493324]/20 text-sm text-[#493324]">Cancel</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
