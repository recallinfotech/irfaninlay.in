<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="flex flex-wrap items-center justify-between gap-4">
  <div class="flex flex-wrap items-center gap-2">
    <?php foreach (['all' => 'All', 'new' => 'New', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'archived' => 'Archived'] as $k => $label): ?>
      <a href="<?= site_url('admin/enquiries') . ($k === 'all' ? '' : '?status=' . $k) ?>" class="px-3.5 py-2 rounded-lg text-xs font-medium <?= $statusFilter === $k ? 'bg-[#0E4D2B] text-[#FAF7F0]' : 'bg-white border border-[#0E4D2B]/15 text-[#0E4D2B]' ?>">
        <?= esc($label) ?>
      </a>
    <?php endforeach; ?>
  </div>
  <a href="<?= site_url('admin/enquiries/create') ?>" class="px-4 py-2.5 rounded-lg bg-[#0E4D2B] text-[#FAF7F0] text-xs font-medium hover:bg-[#0A391F]">+ Add Enquiry</a>
</div>

<div class="bg-white rounded-xl border border-[#0E4D2B]/10 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-[#FAF7F0] text-xs uppercase text-[#4B564D]">
        <tr>
          <th class="px-5 py-3">Ref &amp; Date</th>
          <th class="px-5 py-3">Customer</th>
          <th class="px-5 py-3">Subject &amp; Message</th>
          <th class="px-5 py-3">Status</th>
          <th class="px-5 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#0E4D2B]/10">
        <?php foreach ($enquiries as $e): ?>
        <tr>
          <td class="px-5 py-3 whitespace-nowrap">
            <p class="font-medium text-[#0E4D2B] tabular-nums"><?= esc($e['reference_code']) ?></p>
            <p class="text-[11px] text-[#4B564D]"><?= esc($e['created_at']) ?></p>
          </td>
          <td class="px-5 py-3">
            <p class="font-medium text-[#1B241E]"><?= esc($e['name']) ?></p>
            <p class="text-xs text-[#4B564D]"><?= esc($e['mobile']) ?></p>
            <p class="text-xs text-[#4B564D]"><?= esc($e['email']) ?></p>
          </td>
          <td class="px-5 py-3 max-w-md">
            <p class="font-medium text-[#1B241E]"><?= esc($e['subject']) ?></p>
            <p class="text-xs text-[#4B564D] line-clamp-2"><?= esc($e['message']) ?></p>
          </td>
          <td class="px-5 py-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-[#EFE7D4] text-[#0E4D2B]"><?= esc($e['status']) ?></span>
          </td>
          <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
            <a href="<?= esc(whatsapp_url($e['mobile'], "Hello {$e['name']}, regarding your enquiry ({$e['reference_code']}): {$e['subject']}")) ?>" target="_blank" class="inline-block px-2.5 py-1.5 rounded bg-emerald-50 text-emerald-800 text-xs font-medium">WhatsApp</a>
            <a href="<?= site_url('admin/enquiries/edit/' . $e['id']) ?>" class="inline-block px-3 py-1.5 rounded border border-[#0E4D2B]/20 text-xs font-medium text-[#0E4D2B] hover:bg-[#EFE7D4]/40">Edit</a>
            <form method="post" action="<?= site_url('admin/enquiries/delete/' . $e['id']) ?>" class="inline" onsubmit="return confirm('Delete this enquiry?')">
              <?= csrf_field() ?>
              <button type="submit" class="px-3 py-1.5 rounded bg-red-50 text-red-700 text-xs font-medium hover:bg-red-100">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
