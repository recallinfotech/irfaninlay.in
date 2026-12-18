<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between">
  <p class="text-sm text-[#4B564D]">Manage brand details, WhatsApp number, address, map URLs, social links &amp; SEO defaults.</p>
  <a href="<?= site_url('admin/settings/create') ?>" class="px-4 py-2.5 rounded-lg bg-[#0E4D2B] text-[#FAF7F0] text-xs font-medium hover:bg-[#0A391F]">+ Add Settings Profile</a>
</div>

<div class="bg-white rounded-xl border border-[#0E4D2B]/10 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-[#FAF7F0] text-xs uppercase text-[#4B564D]">
        <tr>
          <th class="px-5 py-3">Profile &amp; Brand</th>
          <th class="px-5 py-3">Contact &amp; WhatsApp</th>
          <th class="px-5 py-3">City / Country</th>
          <th class="px-5 py-3">Status</th>
          <th class="px-5 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#0E4D2B]/10">
        <?php foreach ($items as $item): ?>
        <tr>
          <td class="px-5 py-3">
            <div class="flex items-center gap-3">
              <?php if (! empty($item['logo'])): ?>
              <img src="<?= esc(asset_url($item['logo'])) ?>" alt="" class="h-10 w-auto max-w-[80px] object-contain rounded border border-[#0E4D2B]/10 bg-[#FAF7F0] p-1" />
              <?php endif; ?>
              <div>
                <p class="font-medium text-[#1B241E]"><?= esc($item['setting_name']) ?></p>
                <p class="text-xs text-[#4B564D]"><?= esc($item['brand_name']) ?> · <?= esc($item['tagline']) ?></p>
              </div>
            </div>
          </td>
          <td class="px-5 py-3 text-xs">
            <p>WA: <?= esc($item['whatsapp_number']) ?></p>
            <p class="text-[#4B564D]"><?= esc($item['email']) ?></p>
          </td>
          <td class="px-5 py-3 text-xs"><?= esc($item['city_state_pin']) ?></td>
          <td class="px-5 py-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $item['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' ?>">
              <?= $item['is_active'] ? 'Active' : 'Standby' ?>
            </span>
          </td>
          <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
            <a href="<?= site_url('admin/settings/edit/' . $item['id']) ?>" class="inline-block px-3 py-1.5 rounded border border-[#0E4D2B]/20 text-xs font-medium text-[#0E4D2B] hover:bg-[#EFE7D4]/40">Edit</a>
            <form method="post" action="<?= site_url('admin/settings/delete/' . $item['id']) ?>" class="inline" onsubmit="return confirm('Delete this settings profile?')">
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
