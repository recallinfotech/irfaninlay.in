<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-xl border border-[#493324]/10 p-6 lg:p-8 max-w-2xl">
  <form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data" class="space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Category Name *</label>
        <input type="text" name="name" required value="<?= esc(old('name', $category['name'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Slug (auto if blank)</label>
        <input type="text" name="slug" value="<?= esc(old('slug', $category['slug'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Description</label>
      <textarea name="description" rows="3" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('description', $category['description'] ?? '')) ?></textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Upload Image</label>
        <input type="file" name="image_file" accept="image/*" class="w-full text-xs" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Or Image Path</label>
        <input type="text" name="image" value="<?= esc(old('image', $category['image'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 items-center">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Sort Order</label>
        <input type="number" name="sort_order" value="<?= esc(old('sort_order', $category['sort_order'] ?? 0)) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <label class="flex items-center gap-2 text-sm pt-4">
        <input type="checkbox" name="is_spotlight" value="1" <?= old('is_spotlight', $category['is_spotlight'] ?? 0) ? 'checked' : '' ?> class="accent-[#493324]" />
        <span>Spotlight Banner</span>
      </label>
      <label class="flex items-center gap-2 text-sm pt-4">
        <input type="checkbox" name="is_active" value="1" <?= old('is_active', $category['is_active'] ?? 1) ? 'checked' : '' ?> class="accent-[#493324]" />
        <span>Active</span>
      </label>
    </div>

    <div class="pt-4 flex items-center gap-3">
      <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A]">Save Category</button>
      <a href="<?= site_url('admin/categories') ?>" class="px-5 py-2.5 rounded-lg border border-[#493324]/20 text-sm text-[#493324]">Cancel</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
