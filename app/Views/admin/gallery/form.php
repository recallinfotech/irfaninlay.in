<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-xl border border-[#493324]/10 p-6 lg:p-8 max-w-3xl">
  <form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data" class="space-y-5">
    <?= csrf_field() ?>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Title *</label>
      <input type="text" name="title" required value="<?= esc(old('title', $item['title'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Category *</label>
        <?php $catVal = old('category', $item['category'] ?? 'Marble Flooring'); ?>
        <select name="category" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm">
          <?php foreach ($categories as $cat): ?>
          <option value="<?= esc($cat) ?>" <?= $catVal === $cat ? 'selected' : '' ?>><?= esc($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Media Type *</label>
        <?php $mtVal = old('media_type', $item['media_type'] ?? 'image'); ?>
        <select name="media_type" id="gallery-media-type" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm">
          <option value="image" <?= $mtVal === 'image' ? 'selected' : '' ?>>Photo (Image)</option>
          <option value="video" <?= $mtVal === 'video' ? 'selected' : '' ?>>Workshop Video</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Aspect Ratio</label>
        <?php $arVal = old('aspect_class', $item['aspect_class'] ?? 'aspect-[4/3]'); ?>
        <select name="aspect_class" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm">
          <option value="aspect-[4/3]" <?= $arVal === 'aspect-[4/3]' ? 'selected' : '' ?>>Landscape (4:3)</option>
          <option value="aspect-square" <?= $arVal === 'aspect-square' ? 'selected' : '' ?>>Square (1:1)</option>
          <option value="aspect-[3/4]" <?= $arVal === 'aspect-[3/4]' ? 'selected' : '' ?>>Portrait (3:4)</option>
        </select>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Upload Photo / Video Poster Thumbnail</label>
        <input type="file" name="image_file" accept="image/*" class="w-full text-xs" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Or Image / Poster Path</label>
        <input type="text" name="image" value="<?= esc(old('image', $item['image'] ?? '')) ?>" placeholder="assets/images/..." class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div id="video-fields" class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2 border-t border-[#493324]/10 <?= $mtVal === 'video' ? '' : 'opacity-60' ?>">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Upload Video (MP4 / WebM)</label>
        <input type="file" name="video_file" accept="video/mp4,video/webm,video/quicktime" class="w-full text-xs" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Or Video Path</label>
        <input type="text" name="video_url" value="<?= esc(old('video_url', $item['video_url'] ?? '')) ?>" placeholder="assets/videos/..." class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Duration (e.g. 0:15)</label>
        <input type="text" name="duration" value="<?= esc(old('duration', $item['duration'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Description / Caption</label>
      <textarea name="description" rows="3" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('description', $item['description'] ?? '')) ?></textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Linked Product (optional)</label>
        <?php $lpVal = old('linked_product_slug', $item['linked_product_slug'] ?? ''); ?>
        <select name="linked_product_slug" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm">
          <option value="">-- None --</option>
          <?php foreach ($products as $prod): ?>
          <option value="<?= esc($prod['slug']) ?>" <?= $lpVal === $prod['slug'] ? 'selected' : '' ?>><?= esc($prod['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Sort Order</label>
        <input type="number" name="sort_order" value="<?= esc(old('sort_order', $item['sort_order'] ?? 0)) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <label class="flex items-center gap-2 text-sm">
      <input type="checkbox" name="is_active" value="1" <?= old('is_active', $item['is_active'] ?? 1) ? 'checked' : '' ?> class="accent-[#493324]" />
      <span>Active on Gallery Page</span>
    </label>

    <div class="pt-4 flex items-center gap-3">
      <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A]">Save Gallery Item</button>
      <a href="<?= site_url('admin/gallery') ?>" class="px-5 py-2.5 rounded-lg border border-[#493324]/20 text-sm text-[#493324]">Cancel</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
