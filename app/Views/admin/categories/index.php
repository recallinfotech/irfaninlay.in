<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between">
  <p class="text-sm text-[#5C534A]">Manage craft categories used on the homepage and product catalogue.</p>
  <a href="<?= site_url('admin/categories/create') ?>" class="px-4 py-2.5 rounded-lg bg-[#493324] text-[#FAF8F3] text-xs font-medium hover:bg-[#38261A]">+ Add Category</a>
</div>

<div class="bg-white rounded-xl border border-[#493324]/10 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-[#FAF8F3] text-xs uppercase text-[#5C534A]">
        <tr>
          <th class="px-5 py-3">Image</th>
          <th class="px-5 py-3">Name &amp; Slug</th>
          <th class="px-5 py-3">Spotlight</th>
          <th class="px-5 py-3">Order</th>
          <th class="px-5 py-3">Status</th>
          <th class="px-5 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#493324]/10">
        <?php foreach ($categories as $c): ?>
        <tr>
          <td class="px-5 py-3">
            <?php if (! empty($c['image'])): ?>
            <img src="<?= esc(asset_url($c['image'])) ?>" alt="" class="w-16 h-12 object-cover rounded-lg border border-[#493324]/10" />
            <?php endif; ?>
          </td>
          <td class="px-5 py-3">
            <p class="font-medium text-[#292521]"><?= esc($c['name']) ?></p>
            <p class="text-xs text-[#5C534A]"><?= esc($c['slug']) ?></p>
          </td>
          <td class="px-5 py-3"><?= $c['is_spotlight'] ? 'Yes' : 'No' ?></td>
          <td class="px-5 py-3 tabular-nums"><?= (int) $c['sort_order'] ?></td>
          <td class="px-5 py-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $c['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' ?>">
              <?= $c['is_active'] ? 'Active' : 'Inactive' ?>
            </span>
          </td>
          <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
            <a href="<?= site_url('admin/categories/edit/' . $c['id']) ?>" class="inline-block px-3 py-1.5 rounded border border-[#493324]/20 text-xs font-medium text-[#493324] hover:bg-[#E9DDC9]/40">Edit</a>
            <form method="post" action="<?= site_url('admin/categories/delete/' . $c['id']) ?>" class="inline" onsubmit="return confirm('Delete this category?')">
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
