<?php
$brandName  = $settings['brand_name'] ?? 'Irfan Handicrafts';
$activeMenu = $activeMenu ?? '';
$pageTitle  = $pageTitle ?? 'Admin';
$navItems   = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => site_url('admin/dashboard')],
    ['key' => 'banners', 'label' => 'Banner Section', 'url' => site_url('admin/banners')],
    ['key' => 'categories', 'label' => 'Categories', 'url' => site_url('admin/categories')],
    ['key' => 'services', 'label' => 'Services', 'url' => site_url('admin/services')],
    ['key' => 'products', 'label' => 'Products', 'url' => site_url('admin/products')],
    ['key' => 'gallery', 'label' => 'Gallery (Photo & Video)', 'url' => site_url('admin/gallery')],
    ['key' => 'enquiries', 'label' => 'Enquiries', 'url' => site_url('admin/enquiries')],
    ['key' => 'settings', 'label' => 'Site Settings', 'url' => site_url('admin/settings')],
];
$flashSuccess = session('success');
$flashError   = session('error');
$flashErrors  = session('errors') ?? [];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title><?= esc($pageTitle) ?> — Admin | <?= esc($brandName) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
      .font-serif { font-family: 'Playfair Display', Georgia, serif; }
    </style>
  </head>
  <body class="bg-[#FAF8F3] text-[#292521] antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
      <!-- Sidebar -->
      <aside class="w-full lg:w-64 bg-[#493324] text-[#FAF8F3] shrink-0 flex flex-col">
        <div class="px-6 py-5 border-b border-[#FAF8F3]/10 flex items-center justify-between">
          <div>
            <?php if (! empty($settings['logo'])): ?>
              <a href="<?= site_url('admin/dashboard') ?>" class="block mb-1">
                <img src="<?= esc(asset_url($settings['logo'])) ?>" alt="<?= esc($brandName) ?>" class="h-9 w-auto max-w-[160px] object-contain" />
              </a>
            <?php else: ?>
              <a href="<?= site_url('admin/dashboard') ?>" class="font-serif text-xl font-semibold text-[#FAF8F3] block">
                <?= esc($brandName) ?>
              </a>
            <?php endif; ?>
            <span class="text-[11px] uppercase tracking-widest text-[#B38A4A]">Admin CMS</span>
          </div>
          <button type="button" onclick="document.getElementById('admin-nav').classList.toggle('hidden')" class="lg:hidden px-3 py-1.5 rounded border border-[#FAF8F3]/20 text-xs">
            Menu
          </button>
        </div>

        <nav id="admin-nav" class="hidden lg:block flex-1 px-3 py-4 space-y-1">
          <?php foreach ($navItems as $item): ?>
            <?php $isActive = $activeMenu === $item['key']; ?>
            <a
              href="<?= esc($item['url']) ?>"
              class="block px-4 py-2.5 rounded-lg text-sm font-medium transition-colors <?= $isActive ? 'bg-[#B38A4A] text-[#FAF8F3]' : 'text-[#E9DDC9]/85 hover:bg-[#FAF8F3]/10 hover:text-[#FAF8F3]' ?>"
            >
              <?= esc($item['label']) ?>
            </a>
          <?php endforeach; ?>
        </nav>

        <div class="p-4 border-t border-[#FAF8F3]/10 space-y-2 text-xs">
          <div class="px-2 text-[#E9DDC9]/80 truncate">
            Signed in as <strong class="text-[#FAF8F3]"><?= esc($adminUser['username'] ?? 'admin') ?></strong>
          </div>
          <div class="flex items-center gap-2">
            <a href="<?= base_url('/') ?>" target="_blank" class="flex-1 text-center px-3 py-2 rounded-lg border border-[#FAF8F3]/20 text-[#E9DDC9] hover:bg-[#FAF8F3]/10">
              View Site
            </a>
            <a href="<?= site_url('admin/logout') ?>" class="flex-1 text-center px-3 py-2 rounded-lg bg-[#291C13] text-[#FAF8F3] hover:bg-black/40">
              Logout
            </a>
          </div>
        </div>
      </aside>

      <!-- Main Content -->
      <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-[#493324]/10 px-6 py-4 flex items-center justify-between gap-4">
          <h1 class="font-serif text-2xl font-semibold text-[#493324]"><?= esc($pageTitle) ?></h1>
          <div class="text-xs text-[#5C534A] hidden sm:block">Database: <code>irfaninlay</code></div>
        </header>

        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
          <?php if ($flashSuccess): ?>
          <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-900">
            <?= esc($flashSuccess) ?>
          </div>
          <?php endif; ?>

          <?php if ($flashError): ?>
          <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-900">
            <?= esc($flashError) ?>
          </div>
          <?php endif; ?>

          <?php if (! empty($flashErrors)): ?>
          <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-900 space-y-1">
            <?php foreach ($flashErrors as $err): ?>
              <p><?= esc($err) ?></p>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <?= $this->renderSection('content') ?>
        </main>
      </div>
    </div>
  </body>
</html>
