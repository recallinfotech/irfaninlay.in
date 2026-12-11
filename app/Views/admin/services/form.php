<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-xl border border-[#493324]/10 p-6 lg:p-8 max-w-3xl">
  <form method="post" action="<?= esc($action) ?>" class="space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Service Title *</label>
        <input type="text" name="title" required value="<?= esc(old('title', $service['title'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Slug (auto if blank)</label>
        <input type="text" name="slug" value="<?= esc(old('slug', $service['slug'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Short Summary *</label>
      <textarea name="summary" rows="2" required class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('summary', $service['summary'] ?? '')) ?></textarea>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Full Description *</label>
      <textarea name="description" rows="4" required class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('description', $service['description'] ?? '')) ?></textarea>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Included Deliverables (one per line)</label>
      <textarea name="deliverables_text" rows="4" placeholder="Site-ready AutoCAD floor layout&#10;Genuine Makrana marble" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('deliverables_text', $service['deliverables_text'] ?? '')) ?></textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Turnaround</label>
        <input type="text" name="turnaround" value="<?= esc(old('turnaround', $service['turnaround'] ?? '2–4 Weeks')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Icon</label>
        <?php $iconVal = old('icon_name', $service['icon_name'] ?? 'Hammer'); ?>
        <select name="icon_name" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm">
          <?php foreach (['Compass', 'Hammer', 'PenTool', 'Sparkles', 'PackageCheck'] as $ic): ?>
          <option value="<?= $ic ?>" <?= $iconVal === $ic ? 'selected' : '' ?>><?= $ic ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Sort Order</label>
        <input type="number" name="sort_order" value="<?= esc(old('sort_order', $service['sort_order'] ?? 1)) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <label class="flex items-center gap-2 text-sm">
      <input type="checkbox" name="is_active" value="1" <?= old('is_active', $service['is_active'] ?? 1) ? 'checked' : '' ?> class="accent-[#493324]" />
      <span>Active</span>
    </label>

    <div class="pt-4 flex items-center gap-3">
      <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A]">Save Service</button>
      <a href="<?= site_url('admin/services') ?>" class="px-5 py-2.5 rounded-lg border border-[#493324]/20 text-sm text-[#493324]">Cancel</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
