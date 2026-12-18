<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between">
  <p class="text-sm text-[#4B564D]">Manage handcrafted products, marble flooring modules, images, and specifications.</p>
  <a href="<?= site_url('admin/products/create') ?>" class="px-4 py-2.5 rounded-lg bg-[#0E4D2B] text-[#FAF7F0] text-xs font-medium hover:bg-[#0A391F]">+ Add Product</a>
</div>

<div class="bg-white rounded-xl border border-[#0E4D2B]/10 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-[#FAF7F0] text-xs uppercase text-[#4B564D]">
        <tr>
          <th class="px-5 py-3">Image</th>
          <th class="px-5 py-3">Product &amp; SKU</th>
          <th class="px-5 py-3">Category</th>
          <th class="px-5 py-3">Price</th>
          <th class="px-5 py-3">Flags</th>
          <th class="px-5 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#0E4D2B]/10">
        <?php foreach ($products as $p): ?>
        <tr>
          <td class="px-5 py-3">
            <?php if (! empty($p['primary_image'])): ?>
            <img src="<?= esc(asset_url($p['primary_image'])) ?>" alt="" class="w-16 h-12 object-cover rounded-lg border border-[#0E4D2B]/10" />
            <?php endif; ?>
          </td>
          <td class="px-5 py-3">
            <p class="font-medium text-[#1B241E]"><?= esc($p['name']) ?></p>
            <p class="text-xs text-[#4B564D] tabular-nums"><?= esc($p['sku']) ?> · <?= esc($p['dimensions']) ?></p>
          </td>
          <td class="px-5 py-3 text-xs"><?= esc($p['category_name'] ?? '') ?></td>
          <td class="px-5 py-3 text-xs font-medium tabular-nums"><?= esc($p['price_display']) ?></td>
          <td class="px-5 py-3 space-x-1">
            <?php if ($p['is_featured']): ?><span class="px-2 py-0.5 rounded bg-[#C48F23]/20 text-[#0E4D2B] text-[11px]">Featured</span><?php endif; ?>
            <span class="px-2 py-0.5 rounded text-[11px] <?= $p['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' ?>">
              <?= $p['is_active'] ? 'Active' : 'Hidden' ?>
            </span>
          </td>
          <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
            <a href="<?= site_url('products/' . $p['slug']) ?>" target="_blank" class="inline-block px-2.5 py-1.5 rounded border border-[#0E4D2B]/15 text-xs text-[#4B564D]">View</a>
            <a href="<?= site_url('admin/products/edit/' . $p['id']) ?>" class="inline-block px-3 py-1.5 rounded border border-[#0E4D2B]/20 text-xs font-medium text-[#0E4D2B] hover:bg-[#EFE7D4]/40">Edit</a>
            <form method="post" action="<?= site_url('admin/products/delete/' . $p['id']) ?>" class="inline" onsubmit="return confirm('Delete this product?')">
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
