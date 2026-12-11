<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between">
  <p class="text-sm text-[#5C534A]">Manage artisan workshop videos and high-resolution craft &amp; flooring photography.</p>
  <a href="<?= site_url('admin/gallery/create') ?>" class="px-4 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-xs font-medium hover:bg-[#38261A]">+ Add Photo / Video</a>
</div>

<div class="bg-white rounded-xl border border-[#493324]/10 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-[#FAF8F3] text-xs uppercase text-[#5C534A]">
        <tr>
          <th class="px-5 py-3">Media</th>
          <th class="px-5 py-3">Title &amp; Category</th>
          <th class="px-5 py-3">Type</th>
          <th class="px-5 py-3">Order</th>
          <th class="px-5 py-3">Status</th>
          <th class="px-5 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#493324]/10">
        <?php foreach ($items as $item): ?>
        <tr>
          <td class="px-5 py-3">
            <img src="<?= esc(asset_url($item['image'])) ?>" alt="" class="w-20 h-14 object-cover rounded-lg border border-[#493324]/10" />
          </td>
          <td class="px-5 py-3">
            <p class="font-medium text-[#292521]"><?= esc($item['title']) ?></p>
            <p class="text-xs text-[#5C534A]"><?= esc($item['category']) ?></p>
          </td>
          <td class="px-5 py-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $item['media_type'] === 'video' ? 'bg-amber-100 text-amber-900' : 'bg-[#E9DDC9] text-[#493324]' ?>">
              <?= strtoupper(esc($item['media_type'])) ?>
            </span>
          </td>
          <td class="px-5 py-3 tabular-nums"><?= (int) $item['sort_order'] ?></td>
          <td class="px-5 py-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $item['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' ?>">
              <?= $item['is_active'] ? 'Active' : 'Hidden' ?>
            </span>
          </td>
          <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
            <a href="<?= site_url('admin/gallery/edit/' . $item['id']) ?>" class="inline-block px-3 py-1.5 rounded border border-[#493324]/20 text-xs font-medium text-[#493324] hover:bg-[#E9DDC9]/40">Edit</a>
            <form method="post" action="<?= site_url('admin/gallery/delete/' . $item['id']) ?>" class="inline" onsubmit="return confirm('Delete this gallery item?')">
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
