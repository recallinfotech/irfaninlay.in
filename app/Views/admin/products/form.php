<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-xl border border-[#493324]/10 p-6 lg:p-8 max-w-4xl space-y-6">
  <form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data" class="space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <div class="sm:col-span-2">
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Product Name *</label>
        <input type="text" name="name" required value="<?= esc(old('name', $product['name'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">SKU *</label>
        <input type="text" name="sku" required value="<?= esc(old('sku', $product['sku'] ?? '')) ?>" placeholder="IH-FL-710" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Category *</label>
        <?php $catVal = (int) old('category_id', $product['category_id'] ?? 0); ?>
        <select name="category_id" required class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm">
          <?php foreach ($categories as $cat): ?>
          <option value="<?= (int) $cat['id'] ?>" <?= $catVal === (int) $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">URL Slug (auto if blank)</label>
        <input type="text" name="slug" value="<?= esc(old('slug', $product['slug'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Short Description</label>
      <textarea name="short_description" rows="2" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('short_description', $product['short_description'] ?? '')) ?></textarea>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Full Description</label>
      <textarea name="full_description" rows="4" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('full_description', $product['full_description'] ?? '')) ?></textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Numeric Starting Price (INR) *</label>
        <input type="number" step="0.01" name="price" required value="<?= esc(old('price', $product['price'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Price Display Label</label>
        <input type="text" name="price_display" value="<?= esc(old('price_display', $product['price_display'] ?? '')) ?>" placeholder="Starts from ₹2,400 / sq. ft." class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Price Note</label>
        <input type="text" name="price_note" value="<?= esc(old('price_note', $product['price_note'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Material</label>
        <input type="text" name="material" value="<?= esc(old('material', $product['material'] ?? '')) ?>" placeholder="Makrana Marble" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Finish / Craft</label>
        <input type="text" name="finish" value="<?= esc(old('finish', $product['finish'] ?? '')) ?>" placeholder="Pietra Dura Stone Inlay" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Origin</label>
        <input type="text" name="origin" value="<?= esc(old('origin', $product['origin'] ?? 'India')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Dimensions (in / sq. ft.)</label>
        <input type="text" name="dimensions" value="<?= esc(old('dimensions', $product['dimensions'] ?? '')) ?>" placeholder="48 × 48 in (16 sq. ft.)" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Weight</label>
        <input type="text" name="weight" value="<?= esc(old('weight', $product['weight'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Lead Time</label>
        <input type="text" name="lead_time" value="<?= esc(old('lead_time', $product['lead_time'] ?? 'Made to order (14–21 days)')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2 border-t border-[#493324]/10">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Upload Primary Image</label>
        <input type="file" name="primary_image_file" accept="image/*" class="w-full text-xs" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Or Primary Image Path</label>
        <input type="text" name="primary_image" value="<?= esc(old('primary_image', $product['primary_image'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Upload Additional Gallery Images (multiple allowed)</label>
      <input type="file" name="gallery_images[]" multiple accept="image/*" class="w-full text-xs" />
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Specifications (one per line as <code>Label: Value</code>)</label>
      <textarea name="specifications_text" rows="5" placeholder="SKU: IH-FL-701&#10;Slab Thickness: 0.75 in Makrana Marble" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('specifications_text', $product['specifications_text'] ?? '')) ?></textarea>
    </div>

    <div class="flex flex-wrap items-center gap-6 text-sm">
      <label class="flex items-center gap-2">
        <input type="checkbox" name="is_customizable" value="1" <?= old('is_customizable', $product['is_customizable'] ?? 1) ? 'checked' : '' ?> class="accent-[#493324]" />
        <span>Customization Available</span>
      </label>
      <label class="flex items-center gap-2">
        <input type="checkbox" name="is_featured" value="1" <?= old('is_featured', $product['is_featured'] ?? 0) ? 'checked' : '' ?> class="accent-[#493324]" />
        <span>Featured on Home</span>
      </label>
      <label class="flex items-center gap-2">
        <input type="checkbox" name="is_active" value="1" <?= old('is_active', $product['is_active'] ?? 1) ? 'checked' : '' ?> class="accent-[#493324]" />
        <span>Active</span>
      </label>
    </div>

    <div class="pt-4 flex items-center gap-3">
      <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A]">Save Product</button>
      <a href="<?= site_url('admin/products') ?>" class="px-5 py-2.5 rounded-lg border border-[#493324]/20 text-sm text-[#493324]">Cancel</a>
    </div>
  </form>

  <?php if (! empty($images)): ?>
  <div class="pt-6 border-t border-[#493324]/10">
    <h3 class="font-serif text-lg font-semibold text-[#493324] mb-3">Existing Product Images</h3>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      <?php foreach ($images as $img): ?>
      <div class="border border-[#493324]/15 rounded-lg p-2 space-y-2 bg-[#FAF8F3]">
        <img src="<?= esc(asset_url($img['url'])) ?>" alt="" class="w-full h-24 object-cover rounded" />
        <div class="flex items-center justify-between text-[11px]">
          <span><?= $img['is_primary'] ? 'Primary' : 'Gallery' ?></span>
          <form method="post" action="<?= site_url('admin/products/delete-image/' . $img['id']) ?>" onsubmit="return confirm('Remove this image?')">
            <?= csrf_field() ?>
            <button type="submit" class="text-red-700 hover:underline">Remove</button>
          </form>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
