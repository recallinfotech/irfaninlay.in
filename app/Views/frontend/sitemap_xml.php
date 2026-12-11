<?= '<?xml version="1.0" encoding="UTF-8"?>' ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= esc(base_url('/')) ?></loc><changefreq>weekly</changefreq><priority>1.0</priority></url>
  <url><loc><?= esc(site_url('about')) ?></loc><changefreq>monthly</changefreq><priority>0.8</priority></url>
  <url><loc><?= esc(site_url('services')) ?></loc><changefreq>monthly</changefreq><priority>0.8</priority></url>
  <url><loc><?= esc(site_url('products')) ?></loc><changefreq>weekly</changefreq><priority>0.9</priority></url>
  <url><loc><?= esc(site_url('gallery')) ?></loc><changefreq>weekly</changefreq><priority>0.8</priority></url>
  <url><loc><?= esc(site_url('contact')) ?></loc><changefreq>monthly</changefreq><priority>0.8</priority></url>
  <url><loc><?= esc(site_url('privacy-policy')) ?></loc><changefreq>yearly</changefreq><priority>0.3</priority></url>
  <url><loc><?= esc(site_url('terms-and-conditions')) ?></loc><changefreq>yearly</changefreq><priority>0.3</priority></url>
  <?php foreach ($categories as $cat): ?>
  <url><loc><?= esc(site_url('products') . '?category=' . urlencode($cat['slug'])) ?></loc><changefreq>weekly</changefreq><priority>0.8</priority></url>
  <?php endforeach; ?>
  <?php foreach ($products as $prod): ?>
  <url><loc><?= esc(site_url('products/' . $prod['slug'])) ?></loc><changefreq>monthly</changefreq><priority>0.7</priority></url>
  <?php endforeach; ?>
</urlset>
