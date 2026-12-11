<?php

namespace App\Controllers;

use App\Models\BannerModel;
use App\Models\CategoryModel;
use App\Models\EnquiryModel;
use App\Models\GalleryItemModel;
use App\Models\ProductModel;
use App\Models\ServiceModel;
use App\Models\SiteSettingModel;

class SiteController extends BaseController
{
    protected SiteSettingModel $settingModel;
    protected CategoryModel $categoryModel;
    protected BannerModel $bannerModel;
    protected ServiceModel $serviceModel;
    protected ProductModel $productModel;
    protected GalleryItemModel $galleryModel;
    protected EnquiryModel $enquiryModel;

    public function __construct()
    {
        $this->settingModel  = new SiteSettingModel();
        $this->categoryModel = new CategoryModel();
        $this->bannerModel   = new BannerModel();
        $this->serviceModel  = new ServiceModel();
        $this->productModel  = new ProductModel();
        $this->galleryModel  = new GalleryItemModel();
        $this->enquiryModel  = new EnquiryModel();
    }

    private function baseViewData(string $activeNav = ''): array
    {
        $settings   = $this->settingModel->getActiveSettings();
        $categories = $this->categoryModel->getActiveCategories();

        return [
            'settings'   => $settings,
            'categories' => $categories,
            'activeNav'  => $activeNav,
        ];
    }

    private function buildLocalBusinessSchema(array $settings): array
    {
        $schema = [
            '@context'     => 'https://schema.org',
            '@type'        => 'HomeGoodsStore',
            'name'         => $settings['brand_name'],
            'description'  => $settings['meta_description'] ?? $settings['footer_about'],
            'url'          => base_url('/'),
            'image'        => asset_url($settings['default_og_image'] ?? 'assets/images/hero_irfan_handicrafts_1794927491131.jpg'),
            'telephone'    => $settings['phone_display'],
            'email'        => $settings['email'],
            'foundingDate' => '1989',
            'priceRange'   => '₹₹₹',
            'address'      => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => trim($settings['address_line1'] . ', ' . ($settings['address_line2'] ?? ''), ', '),
                'addressLocality' => $settings['city_state_pin'],
                'addressCountry'  => $settings['country'] ?? 'IN',
            ],
            'sameAs'       => array_values(array_filter([
                $settings['instagram_url'] ?? '',
                $settings['facebook_url'] ?? '',
                $settings['pinterest_url'] ?? '',
                $settings['linkedin_url'] ?? '',
            ])),
        ];
        if (! empty($settings['logo'])) {
            $schema['logo'] = asset_url($settings['logo']);
        }

        return $schema;
    }

    private function buildBreadcrumbSchema(array $items): array
    {
        $elements = [];
        foreach ($items as $idx => $item) {
            $elements[] = [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'name'     => $item['name'],
                'item'     => $item['url'],
            ];
        }

        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $elements,
        ];
    }

    public function home(): string
    {
        $data = $this->baseViewData('home');
        $s    = $data['settings'];

        $banners           = $this->bannerModel->getActiveBanners();
        $spotlightCategory = $this->categoryModel->getSpotlightCategory();
        $classicCategories = array_values(array_filter($data['categories'], static function ($cat) use ($spotlightCategory) {
            return ! $spotlightCategory || (int) $cat['id'] !== (int) $spotlightCategory['id'];
        }));

        $data['banners']           = $banners;
        $data['heroBanner']        = $banners[0] ?? null;
        $data['spotlightCategory'] = $spotlightCategory;
        $data['classicCategories'] = $classicCategories;
        $data['featuredProducts']  = $this->productModel->getFeatured(8);
        $data['services']          = $this->serviceModel->getActiveServices(4);
        $data['galleryPreview']    = $this->galleryModel->getActiveGallery(null, 6);
        $data['whyChooseUs']       = [
            ['number' => '01', 'title' => 'Quality Craftsmanship', 'description' => 'Every creation is shaped by seasoned guild artisans using kiln-dried hardwoods, genuine Makrana marble, and heavy-gauge solid brass.'],
            ['number' => '02', 'title' => 'Unique Handmade Designs', 'description' => 'From bespoke inlaid marble flooring replacing ordinary tiles to hand-carved furniture, every piece carries singular human artistry.'],
            ['number' => '03', 'title' => 'Customization Available', 'description' => 'Tailor exact dimensions in inches or sq. ft., wood stains, stone palettes, and bespoke monograms for your home or architectural project.'],
            ['number' => '04', 'title' => 'Attention to Detail', 'description' => 'From seamless marble floor joints and brass inlays to multi-coat natural wax finishes, every millimeter is inspected by hand.'],
            ['number' => '05', 'title' => 'Customer Satisfaction', 'description' => 'Dedicated WhatsApp concierge guidance, workshop progress videos, and protective museum-grade crating for safe delivery.'],
        ];

        $data['seo'] = [
            'title'       => $s['meta_title'] ?: "{$s['brand_name']} — {$s['tagline']}",
            'description' => $s['meta_description'] ?: $s['footer_about'],
            'canonical'   => base_url('/'),
            'ogImage'     => asset_url($banners[0]['image'] ?? ($s['default_og_image'] ?? '')),
            'jsonLd'      => [
                $this->buildLocalBusinessSchema($s),
                [
                    '@context'        => 'https://schema.org',
                    '@type'           => 'WebSite',
                    'name'            => $s['brand_name'],
                    'url'             => base_url('/'),
                    'potentialAction' => [
                        '@type'       => 'SearchAction',
                        'target'      => base_url('products') . '?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];

        return view('frontend/home', $data);
    }

    public function about(): string
    {
        $data = $this->baseViewData('about');
        $s    = $data['settings'];

        $data['seo'] = [
            'title'       => "About Us — Heritage Guild Artisans Since 1989 | {$s['brand_name']}",
            'description' => "Meet {$s['brand_name']}: over 35 years uniting 120+ master woodcarvers, Agra Pietra Dura marble inlay artisans, and Moradabad brassworkers.",
            'canonical'   => site_url('about'),
            'ogImage'     => asset_url('assets/images/artisan_workshop_craft_1794927491882.jpg'),
            'jsonLd'      => [
                $this->buildLocalBusinessSchema($s),
                $this->buildBreadcrumbSchema([
                    ['name' => 'Home', 'url' => base_url('/')],
                    ['name' => 'About Us', 'url' => site_url('about')],
                ]),
            ],
        ];

        return view('frontend/about', $data);
    }

    public function services(): string
    {
        $data             = $this->baseViewData('services');
        $s                = $data['settings'];
        $data['services'] = $this->serviceModel->getActiveServices();

        $serviceList = [];
        foreach ($data['services'] as $idx => $svc) {
            $serviceList[] = [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'item'     => [
                    '@type'       => 'Service',
                    'name'        => $svc['title'],
                    'description' => $svc['description'],
                    'provider'    => ['@type' => 'Organization', 'name' => $s['brand_name']],
                ],
            ];
        }

        $data['seo'] = [
            'title'       => "Bespoke Craft & Marble Inlay Services | {$s['brand_name']}",
            'description' => 'Custom Makrana marble floor inlays, handcrafted wood and brass manufacturing, architectural decor solutions, and bulk hospitality commissions.',
            'canonical'   => site_url('services'),
            'jsonLd'      => [
                [
                    '@context'        => 'https://schema.org',
                    '@type'           => 'ItemList',
                    'name'            => "{$s['brand_name']} Services",
                    'itemListElement' => $serviceList,
                ],
                $this->buildBreadcrumbSchema([
                    ['name' => 'Home', 'url' => base_url('/')],
                    ['name' => 'Services', 'url' => site_url('services')],
                ]),
            ],
        ];

        return view('frontend/services', $data);
    }

    public function products(): string
    {
        $data        = $this->baseViewData('products');
        $s           = $data['settings'];
        $priceBounds = $this->productModel->getPriceBounds();

        $filters = [
            'search'       => (string) ($this->request->getGet('q') ?? ''),
            'category'     => (string) ($this->request->getGet('category') ?? 'all'),
            'price_preset' => (string) ($this->request->getGet('price_preset') ?? 'all'),
            'max_price'    => (string) ($this->request->getGet('max_price') ?? ''),
            'material'     => (string) ($this->request->getGet('material') ?? 'all'),
            'finish'       => (string) ($this->request->getGet('finish') ?? 'all'),
            'customizable' => $this->request->getGet('customizable') === '1',
            'sort'         => (string) ($this->request->getGet('sort') ?? 'latest'),
            'page'         => (int) ($this->request->getGet('page') ?? 1),
            'per_page'     => 6,
        ];

        $minPrice = null;
        $maxPrice = null;
        if ($filters['price_preset'] === 'under-15k') {
            $maxPrice = 14999;
        } elseif ($filters['price_preset'] === '15k-30k') {
            $minPrice = 15000;
            $maxPrice = 30000;
        } elseif ($filters['price_preset'] === 'above-30k') {
            $minPrice = 30001;
        }
        if ($filters['max_price'] !== '' && (int) $filters['max_price'] < $priceBounds['max']) {
            $customMax = (int) $filters['max_price'];
            $maxPrice  = $maxPrice !== null ? min($maxPrice, $customMax) : $customMax;
        }

        $queryParams = array_merge($filters, [
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
        ]);

        $result          = $this->productModel->queryCatalog($queryParams);
        $activeCategory  = null;
        foreach ($data['categories'] as $cat) {
            if ($cat['slug'] === $filters['category']) {
                $activeCategory = $cat;
                break;
            }
        }

        $data['filters']        = $filters;
        $data['result']         = $result;
        $data['materials']      = $this->productModel->getDistinctMaterials();
        $data['finishes']       = $this->productModel->getDistinctFinishes();
        $data['priceBounds']    = $priceBounds;
        $data['activeCategory'] = $activeCategory;

        $canonical = $activeCategory
            ? site_url('products') . '?category=' . urlencode($activeCategory['slug'])
            : site_url('products');

        $hasFacets = $filters['search'] !== '' || $filters['price_preset'] !== 'all'
            || ($filters['max_price'] !== '' && (int) $filters['max_price'] < $priceBounds['max'])
            || $filters['material'] !== 'all' || $filters['finish'] !== 'all'
            || $filters['customizable'] || $filters['sort'] !== 'latest' || $filters['page'] > 1;

        $seoTitle = $activeCategory
            ? "{$activeCategory['name']} — Handcrafted Catalogue | {$s['brand_name']}"
            : "Handcrafted Product Catalogue | {$s['brand_name']}";
        $seoDesc = $activeCategory
            ? "{$activeCategory['description']} Browse {$activeCategory['name']} pieces and enquire via WhatsApp."
            : 'Explore Makrana marble Pietra Dura floor inlays, hand-carved woodwork, Moradabad brassware, and custom home decor.';

        $breadcrumbs = [
            ['name' => 'Home', 'url' => base_url('/')],
            ['name' => 'Products', 'url' => site_url('products')],
        ];
        if ($activeCategory) {
            $breadcrumbs[] = ['name' => $activeCategory['name'], 'url' => $canonical];
        }

        $data['seo'] = [
            'title'       => $seoTitle,
            'description' => $seoDesc,
            'canonical'   => $canonical,
            'robots'      => $hasFacets ? 'noindex, follow' : 'index, follow',
            'ogImage'     => asset_url($activeCategory['image'] ?? ($s['default_og_image'] ?? '')),
            'jsonLd'      => [
                [
                    '@context'    => 'https://schema.org',
                    '@type'       => 'CollectionPage',
                    'name'        => $activeCategory['name'] ?? 'Artisanal Product Collection',
                    'description' => $seoDesc,
                    'url'         => $canonical,
                ],
                $this->buildBreadcrumbSchema($breadcrumbs),
            ],
        ];

        return view('frontend/products', $data);
    }

    public function productDetail(string $slug)
    {
        $data    = $this->baseViewData('products');
        $s       = $data['settings'];
        $product = $this->productModel->getBySlugWithDetails($slug);

        if (! $product) {
            $this->response->setStatusCode(404);
            $data['seo'] = [
                'title'       => "Handcrafted Piece Not Found | {$s['brand_name']}",
                'description' => 'The requested handcrafted creation could not be found.',
                'canonical'   => site_url('products'),
                'robots'      => 'noindex, nofollow',
            ];

            return view('frontend/product_not_found', $data);
        }

        $data['product']         = $product;
        $data['relatedProducts'] = $this->productModel->getRelated((int) $product['id'], (int) $product['category_id'], 4);

        $imageUrls = array_map(static function ($img) {
            return asset_url($img['url']);
        }, $product['images']);

        $data['seo'] = [
            'title'       => "{$product['name']} — {$product['category_name']} | {$s['brand_name']}",
            'description' => "{$product['short_description']} Crafted in {$product['material']} ({$product['dimensions']}). {$product['price_display']}.",
            'canonical'   => site_url('products/' . $product['slug']),
            'ogType'      => 'product',
            'ogImage'     => $imageUrls[0] ?? asset_url($s['default_og_image'] ?? ''),
            'jsonLd'      => [
                [
                    '@context'    => 'https://schema.org',
                    '@type'       => 'Product',
                    'name'        => $product['name'],
                    'sku'         => $product['sku'],
                    'description' => $product['full_description'],
                    'category'    => $product['category_name'],
                    'material'    => $product['material'],
                    'image'       => $imageUrls,
                    'url'         => site_url('products/' . $product['slug']),
                    'brand'       => ['@type' => 'Brand', 'name' => $s['brand_name']],
                    'offers'      => [
                        '@type'         => 'Offer',
                        'url'           => site_url('products/' . $product['slug']),
                        'priceCurrency' => 'INR',
                        'price'         => (float) $product['price'],
                        'availability'  => 'https://schema.org/InStock',
                    ],
                ],
                $this->buildBreadcrumbSchema([
                    ['name' => 'Home', 'url' => base_url('/')],
                    ['name' => 'Products', 'url' => site_url('products')],
                    ['name' => $product['category_name'], 'url' => site_url('products') . '?category=' . urlencode($product['category_slug'])],
                    ['name' => $product['name'], 'url' => site_url('products/' . $product['slug'])],
                ]),
            ],
        ];

        return view('frontend/product_detail', $data);
    }

    public function gallery(): string
    {
        $data           = $this->baseViewData('gallery');
        $s              = $data['settings'];
        $activeCategory = (string) ($this->request->getGet('category') ?? 'All');

        $items                     = $this->galleryModel->getActiveGallery($activeCategory);
        $data['activeCategory']    = $activeCategory;
        $data['galleryCategories'] = array_merge(['All'], GalleryItemModel::CATEGORIES);
        $data['items']             = $items;

        $data['seo'] = [
            'title'       => "Handicraft & Marble Flooring Gallery | {$s['brand_name']}",
            'description' => 'Explore completed Makrana marble floor inlays, woodcarving, Moradabad antique brassware, and live artisan workshop video reels.',
            'canonical'   => site_url('gallery'),
            'jsonLd'      => [
                [
                    '@context'    => 'https://schema.org',
                    '@type'       => 'ImageGallery',
                    'name'        => "Handicraft & Marble Flooring Gallery | {$s['brand_name']}",
                    'description' => 'Archive of Makrana marble floor inlays, woodcarving, brassware, and workshop videos.',
                    'url'         => site_url('gallery'),
                ],
                $this->buildBreadcrumbSchema([
                    ['name' => 'Home', 'url' => base_url('/')],
                    ['name' => 'Gallery', 'url' => site_url('gallery')],
                ]),
            ],
        ];

        return view('frontend/gallery', $data);
    }

    public function contact(): string
    {
        $data = $this->baseViewData('contact');
        $s    = $data['settings'];

        $data['prefillSubject'] = (string) ($this->request->getGet('subject') ?? '');
        $data['prefillProduct'] = (string) ($this->request->getGet('product') ?? '');
        $data['seo']            = [
            'title'       => "Contact Us & WhatsApp Enquiries | {$s['brand_name']}",
            'description' => 'Enquire about custom Makrana marble floor inlays, handcrafted woodwork, brassware, or bulk hospitality orders via WhatsApp, phone, or enquiry form.',
            'canonical'   => site_url('contact'),
            'jsonLd'      => [
                $this->buildLocalBusinessSchema($s),
                $this->buildBreadcrumbSchema([
                    ['name' => 'Home', 'url' => base_url('/')],
                    ['name' => 'Contact Us', 'url' => site_url('contact')],
                ]),
            ],
        ];

        return view('frontend/contact', $data);
    }

    public function submitEnquiry()
    {
        $rules = [
            'name'    => 'required|min_length[2]|max_length[150]',
            'email'   => 'required|valid_email|max_length[160]',
            'mobile'  => 'required|min_length[8]|max_length[40]',
            'subject' => 'required|min_length[2]|max_length[255]',
            'message' => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('contact'))
                ->withInput()
                ->with('validation_errors', $this->validator->getErrors());
        }

        $refCode = $this->enquiryModel->generateReferenceCode();
        $payload = [
            'reference_code' => $refCode,
            'name'           => trim((string) $this->request->getPost('name')),
            'email'          => trim((string) $this->request->getPost('email')),
            'mobile'         => trim((string) $this->request->getPost('mobile')),
            'subject'        => trim((string) $this->request->getPost('subject')),
            'message'        => trim((string) $this->request->getPost('message')),
            'product_slug'   => trim((string) $this->request->getPost('product_slug')) ?: null,
            'status'         => 'new',
        ];

        $this->enquiryModel->insert($payload);

        return redirect()->to(site_url('contact'))
            ->with('enquiry_submitted', $payload);
    }

    public function privacyPolicy(): string
    {
        $data        = $this->baseViewData();
        $s           = $data['settings'];
        $data['seo'] = [
            'title'       => "Privacy Policy | {$s['brand_name']}",
            'description' => "Read how {$s['brand_name']} handles enquiry details, WhatsApp consultations, and personal data privacy.",
            'canonical'   => site_url('privacy-policy'),
            'jsonLd'      => $this->buildBreadcrumbSchema([
                ['name' => 'Home', 'url' => base_url('/')],
                ['name' => 'Privacy Policy', 'url' => site_url('privacy-policy')],
            ]),
        ];

        return view('frontend/privacy_policy', $data);
    }

    public function terms(): string
    {
        $data        = $this->baseViewData();
        $s           = $data['settings'];
        $data['seo'] = [
            'title'       => "Terms & Conditions | {$s['brand_name']}",
            'description' => "Review {$s['brand_name']} terms covering indicative pricing, natural material variations, and custom commissions.",
            'canonical'   => site_url('terms-and-conditions'),
            'jsonLd'      => $this->buildBreadcrumbSchema([
                ['name' => 'Home', 'url' => base_url('/')],
                ['name' => 'Terms & Conditions', 'url' => site_url('terms-and-conditions')],
            ]),
        ];

        return view('frontend/terms', $data);
    }

    public function notFound(): string
    {
        $this->response->setStatusCode(404);
        $data        = $this->baseViewData();
        $s           = $data['settings'];
        $data['seo'] = [
            'title'       => "404 Page Not Found | {$s['brand_name']}",
            'description' => 'The page you are looking for could not be found.',
            'canonical'   => base_url('/'),
            'robots'      => 'noindex, nofollow',
        ];

        return view('frontend/not_found', $data);
    }

    public function sitemap()
    {
        $categories = $this->categoryModel->getActiveCategories();
        $products   = $this->productModel->where('is_active', 1)->findAll();

        $xml = view('frontend/sitemap_xml', [
            'categories' => $categories,
            'products'   => $products,
        ]);

        return $this->response->setContentType('application/xml')->setBody($xml);
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin/\n\nSitemap: " . site_url('sitemap.xml') . "\n";

        return $this->response->setContentType('text/plain')->setBody($content);
    }
}
