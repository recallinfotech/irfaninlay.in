<?php
$brandName = $settings['brand_name'] ?? 'Irfan Handicrafts';
$error     = session('error');
$success   = session('success');
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Admin Login — <?= esc($brandName) ?></title>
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
  <body class="bg-[#FAF7F0] text-[#1B241E] min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl border border-[#0E4D2B]/12 shadow-[0_16px_40px_-16px_rgba(14,77,43,0.2)] p-8 space-y-6">
      <div class="text-center space-y-2">
        <?php if (! empty($settings['logo'])): ?>
          <img src="<?= esc(asset_url($settings['logo'])) ?>" alt="<?= esc($brandName) ?>" class="h-12 w-auto mx-auto object-contain mb-2" />
        <?php endif; ?>
        <p class="text-xs font-medium tracking-widest uppercase text-[#C48F23]">Backend Management</p>
        <h1 class="font-serif text-3xl font-semibold text-[#0E4D2B]"><?= esc($brandName) ?></h1>
        <p class="text-sm text-[#4B564D]">Sign in to manage banners, services, products, gallery, settings &amp; enquiries.</p>
      </div>

      <?php if ($error): ?>
      <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-800">
        <?= esc($error) ?>
      </div>
      <?php endif; ?>

      <?php if ($success): ?>
      <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-800">
        <?= esc($success) ?>
      </div>
      <?php endif; ?>

      <form method="post" action="<?= site_url('admin/login') ?>" class="space-y-4">
        <?= csrf_field() ?>
        <div>
          <label for="identity" class="block text-xs font-medium text-[#0E4D2B] mb-1.5">Username or Email</label>
          <input id="identity" name="identity" type="text" value="<?= esc(old('identity', '')) ?>" required placeholder="admin" class="w-full rounded-lg border border-[#0E4D2B]/20 bg-[#FAF7F0]/60 px-4 py-2.5 text-sm focus:outline-none focus:bg-white focus:border-[#C48F23]" />
        </div>
        <div>
          <label for="password" class="block text-xs font-medium text-[#0E4D2B] mb-1.5">Password</label>
          <input id="password" name="password" type="password" required placeholder="••••••••" class="w-full rounded-lg border border-[#0E4D2B]/20 bg-[#FAF7F0]/60 px-4 py-2.5 text-sm focus:outline-none focus:bg-white focus:border-[#C48F23]" />
        </div>
        <button type="submit" class="w-full py-3 rounded-lg bg-[#0E4D2B] text-[#FAF7F0] text-sm font-medium hover:bg-[#0A391F] transition-colors">
          Sign In to Admin Panel
        </button>
      </form>

      <div class="pt-4 border-t border-[#0E4D2B]/10 flex items-center justify-between text-xs text-[#4B564D]">
        <a href="<?= base_url('/') ?>" class="hover:text-[#0E4D2B] underline underline-offset-4">← Back to Website</a>
        <span>Default: <code>admin</code> / <code>Admin@123</code></span>
      </div>
    </div>
  </body>
</html>
