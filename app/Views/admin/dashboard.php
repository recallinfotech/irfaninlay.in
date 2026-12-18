<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
  <a href="<?= site_url('admin/banners') ?>" class="bg-white rounded-xl p-5 border border-[#0E4D2B]/10 hover:border-[#C48F23] transition-colors">
    <p class="text-xs uppercase tracking-wider text-[#4B564D]">Banners</p>
    <p class="font-serif text-3xl font-semibold text-[#0E4D2B] mt-1"><?= (int) $counts['banners'] ?></p>
    <p class="text-xs text-[#C48F23] mt-2">Manage Hero Banners →</p>
  </a>
  <a href="<?= site_url('admin/services') ?>" class="bg-white rounded-xl p-5 border border-[#0E4D2B]/10 hover:border-[#C48F23] transition-colors">
    <p class="text-xs uppercase tracking-wider text-[#4B564D]">Services</p>
    <p class="font-serif text-3xl font-semibold text-[#0E4D2B] mt-1"><?= (int) $counts['services'] ?></p>
    <p class="text-xs text-[#C48F23] mt-2">Manage Services →</p>
  </a>
  <a href="<?= site_url('admin/products') ?>" class="bg-white rounded-xl p-5 border border-[#0E4D2B]/10 hover:border-[#C48F23] transition-colors">
    <p class="text-xs uppercase tracking-wider text-[#4B564D]">Products</p>
    <p class="font-serif text-3xl font-semibold text-[#0E4D2B] mt-1"><?= (int) $counts['products'] ?></p>
    <p class="text-xs text-[#C48F23] mt-2">Manage Catalogue →</p>
  </a>
  <a href="<?= site_url('admin/gallery') ?>" class="bg-white rounded-xl p-5 border border-[#0E4D2B]/10 hover:border-[#C48F23] transition-colors">
    <p class="text-xs uppercase tracking-wider text-[#4B564D]">Gallery Items</p>
    <p class="font-serif text-3xl font-semibold text-[#0E4D2B] mt-1"><?= (int) $counts['gallery'] ?></p>
    <p class="text-xs text-[#C48F23] mt-2">Photos &amp; Videos →</p>
  </a>
  <a href="<?= site_url('admin/categories') ?>" class="bg-white rounded-xl p-5 border border-[#0E4D2B]/10 hover:border-[#C48F23] transition-colors">
    <p class="text-xs uppercase tracking-wider text-[#4B564D]">Categories</p>
    <p class="font-serif text-3xl font-semibold text-[#0E4D2B] mt-1"><?= (int) $counts['categories'] ?></p>
    <p class="text-xs text-[#C48F23] mt-2">Manage Categories →</p>
  </a>
  <a href="<?= site_url('admin/enquiries') ?>" class="bg-white rounded-xl p-5 border border-[#0E4D2B]/10 hover:border-[#C48F23] transition-colors">
    <p class="text-xs uppercase tracking-wider text-[#4B564D]">Enquiries (<?= (int) $counts['newEnquiries'] ?> New)</p>
    <p class="font-serif text-3xl font-semibold text-[#0E4D2B] mt-1"><?= (int) $counts['enquiries'] ?></p>
    <p class="text-xs text-[#C48F23] mt-2">View Enquiries →</p>
  </a>
  <a href="<?= site_url('admin/settings') ?>" class="bg-white rounded-xl p-5 border border-[#0E4D2B]/10 hover:border-[#C48F23] transition-colors">
    <p class="text-xs uppercase tracking-wider text-[#4B564D]">Site Settings</p>
    <p class="font-serif text-3xl font-semibold text-[#0E4D2B] mt-1"><?= (int) $counts['settings'] ?></p>
    <p class="text-xs text-[#C48F23] mt-2">Brand, WhatsApp &amp; SEO →</p>
  </a>
</div>

<div class="bg-white rounded-xl border border-[#0E4D2B]/10 overflow-hidden">
  <div class="px-6 py-4 border-b border-[#0E4D2B]/10 flex items-center justify-between">
    <h2 class="font-serif text-lg font-semibold text-[#0E4D2B]">Recent Enquiries</h2>
    <a href="<?= site_url('admin/enquiries') ?>" class="text-xs font-medium text-[#C48F23] hover:underline">View All</a>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-[#FAF7F0] text-xs uppercase text-[#4B564D]">
        <tr>
          <th class="px-6 py-3">Ref</th>
          <th class="px-6 py-3">Customer</th>
          <th class="px-6 py-3">Subject</th>
          <th class="px-6 py-3">Status</th>
          <th class="px-6 py-3">Date</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#0E4D2B]/10">
        <?php foreach ($recentEnquiries as $enq): ?>
        <tr>
          <td class="px-6 py-3 font-medium text-[#0E4D2B]"><?= esc($enq['reference_code']) ?></td>
          <td class="px-6 py-3"><?= esc($enq['name']) ?><br /><span class="text-xs text-[#4B564D]"><?= esc($enq['mobile']) ?></span></td>
          <td class="px-6 py-3"><?= esc($enq['subject']) ?></td>
          <td class="px-6 py-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-[#EFE7D4] text-[#0E4D2B]"><?= esc($enq['status']) ?></span>
          </td>
          <td class="px-6 py-3 text-xs text-[#4B564D]"><?= esc($enq['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
