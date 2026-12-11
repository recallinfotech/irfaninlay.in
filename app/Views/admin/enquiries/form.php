<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-xl border border-[#493324]/10 p-6 lg:p-8 max-w-3xl">
  <form method="post" action="<?= esc($action) ?>" class="space-y-5">
    <?= csrf_field() ?>

    <?php if (! empty($enquiry['reference_code'])): ?>
    <div class="text-xs text-[#5C534A]">
      Reference: <strong class="text-[#493324]"><?= esc($enquiry['reference_code']) ?></strong>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Customer Name *</label>
        <input type="text" name="name" required value="<?= esc(old('name', $enquiry['name'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Email *</label>
        <input type="email" name="email" required value="<?= esc(old('email', $enquiry['email'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Mobile / WhatsApp *</label>
        <input type="text" name="mobile" required value="<?= esc(old('mobile', $enquiry['mobile'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Status</label>
        <?php $stVal = old('status', $enquiry['status'] ?? 'new'); ?>
        <select name="status" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm">
          <?php foreach (['new' => 'New', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'archived' => 'Archived'] as $k => $lbl): ?>
          <option value="<?= $k ?>" <?= $stVal === $k ? 'selected' : '' ?>><?= $lbl ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Subject *</label>
        <input type="text" name="subject" required value="<?= esc(old('subject', $enquiry['subject'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#493324] mb-1.5">Linked Product Slug (optional)</label>
        <input type="text" name="product_slug" value="<?= esc(old('product_slug', $enquiry['product_slug'] ?? '')) ?>" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm" />
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Customer Message *</label>
      <textarea name="message" rows="4" required class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('message', $enquiry['message'] ?? '')) ?></textarea>
    </div>

    <div>
      <label class="block text-xs font-medium text-[#493324] mb-1.5">Admin Internal Notes</label>
      <textarea name="admin_notes" rows="3" class="w-full rounded-lg border border-[#493324]/20 px-4 py-2.5 text-sm"><?= esc(old('admin_notes', $enquiry['admin_notes'] ?? '')) ?></textarea>
    </div>

    <div class="pt-4 flex items-center gap-3">
      <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-sm font-medium hover:bg-[#38261A]">Save Enquiry</button>
      <a href="<?= site_url('admin/enquiries') ?>" class="px-5 py-2.5 rounded-lg border border-[#493324]/20 text-sm text-[#493324]">Cancel</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
