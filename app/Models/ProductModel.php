<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id',
        'slug',
        'sku',
        'name',
        'short_description',
        'full_description',
        'price',
        'price_display',
        'price_note',
        'material',
        'finish',
        'origin',
        'dimensions',
        'weight',
        'lead_time',
        'is_customizable',
        'is_featured',
        'is_active',
        'primary_image',
        'specifications',
    ];

    public function getFeatured(int $limit = 8): array
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_active', 1)
            ->where('products.is_featured', 1)
            ->orderBy('products.created_at', 'DESC')
            ->findAll($limit);
    }

    public function getAllWithCategory(): array
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->orderBy('products.id', 'DESC')
            ->findAll();
    }

    public function getDistinctMaterials(): array
    {
        $rows = $this->select('material')
            ->distinct()
            ->where('is_active', 1)
            ->orderBy('material', 'ASC')
            ->findAll();

        return array_values(array_filter(array_column($rows, 'material')));
    }

    public function getDistinctFinishes(): array
    {
        $rows = $this->select('finish')
            ->distinct()
            ->where('is_active', 1)
            ->orderBy('finish', 'ASC')
            ->findAll();

        return array_values(array_filter(array_column($rows, 'finish')));
    }

    public function getPriceBounds(): array
    {
        $row = $this->select('MIN(price) AS min_price, MAX(price) AS max_price')
            ->where('is_active', 1)
            ->first();

        return [
            'min' => (int) floor((float) ($row['min_price'] ?? 0)),
            'max' => (int) ceil((float) ($row['max_price'] ?? 100000)),
        ];
    }

    public function queryCatalog(array $params): array
    {
        $search           = trim((string) ($params['search'] ?? ''));
        $categorySlug     = trim((string) ($params['category'] ?? 'all'));
        $minPrice         = isset($params['min_price']) && $params['min_price'] !== '' ? (float) $params['min_price'] : null;
        $maxPrice         = isset($params['max_price']) && $params['max_price'] !== '' ? (float) $params['max_price'] : null;
        $material         = trim((string) ($params['material'] ?? 'all'));
        $finish           = trim((string) ($params['finish'] ?? 'all'));
        $customizableOnly = ! empty($params['customizable']);
        $sort             = (string) ($params['sort'] ?? 'latest');
        $page             = max(1, (int) ($params['page'] ?? 1));
        $perPage          = max(1, (int) ($params['per_page'] ?? 6));

        $builder = $this->db->table('products p')
            ->select('p.*, c.name AS category_name, c.slug AS category_slug')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.is_active', 1);

        if ($categorySlug !== '' && $categorySlug !== 'all') {
            $builder->where('c.slug', $categorySlug);
        }
        if ($minPrice !== null) {
            $builder->where('p.price >=', $minPrice);
        }
        if ($maxPrice !== null) {
            $builder->where('p.price <=', $maxPrice);
        }
        if ($material !== '' && $material !== 'all') {
            $builder->where('p.material', $material);
        }
        if ($finish !== '' && $finish !== 'all') {
            $builder->where('p.finish', $finish);
        }
        if ($customizableOnly) {
            $builder->where('p.is_customizable', 1);
        }
        if ($search !== '') {
            $builder->groupStart()
                ->like('p.name', $search)
                ->orLike('p.short_description', $search)
                ->orLike('p.material', $search)
                ->orLike('p.dimensions', $search)
                ->orLike('p.sku', $search)
                ->orLike('c.name', $search)
                ->groupEnd();
        }

        $total = (int) $builder->countAllResults(false);

        switch ($sort) {
            case 'name-asc':
                $builder->orderBy('p.name', 'ASC');
                break;
            case 'price-asc':
                $builder->orderBy('p.price', 'ASC');
                break;
            case 'price-desc':
                $builder->orderBy('p.price', 'DESC');
                break;
            case 'latest':
            default:
                $builder->orderBy('p.created_at', 'DESC')->orderBy('p.id', 'DESC');
                break;
        }

        $totalPages = max(1, (int) ceil($total / $perPage));
        $safePage   = min($page, $totalPages);
        $offset     = ($safePage - 1) * $perPage;

        $items = $builder->limit($perPage, $offset)->get()->getResultArray();

        return [
            'items'      => $items,
            'total'      => $total,
            'page'       => $safePage,
            'perPage'    => $perPage,
            'totalPages' => $totalPages,
        ];
    }

    public function getBySlugWithDetails(string $slug): ?array
    {
        $product = $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.slug', $slug)
            ->where('products.is_active', 1)
            ->first();

        if (! $product) {
            return null;
        }

        $images = $this->db->table('product_images')
            ->where('product_id', $product['id'])
            ->orderBy('is_primary', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($images) && ! empty($product['primary_image'])) {
            $images = [[
                'id'         => 0,
                'product_id' => $product['id'],
                'url'        => $product['primary_image'],
                'alt'        => $product['name'],
                'caption'    => '',
                'is_primary' => 1,
            ]];
        }

        $product['images']         = $images;
        $product['specifications'] = self::decodeSpecifications($product['specifications'] ?? '');

        return $product;
    }

    public function getRelated(int $productId, int $categoryId, int $limit = 4): array
    {
        $sameCategory = $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_active', 1)
            ->where('products.id !=', $productId)
            ->where('products.category_id', $categoryId)
            ->orderBy('products.created_at', 'DESC')
            ->findAll($limit);

        $remaining = $limit - count($sameCategory);
        if ($remaining <= 0) {
            return $sameCategory;
        }

        $others = $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_active', 1)
            ->where('products.id !=', $productId)
            ->where('products.category_id !=', $categoryId)
            ->orderBy('products.created_at', 'DESC')
            ->findAll($remaining);

        return array_merge($sameCategory, $others);
    }

    public static function decodeSpecifications(?string $raw): array
    {
        if (! $raw) {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return array_values(array_filter($decoded, function ($item) {
                return is_array($item) && isset($item['label'], $item['value']);
            }));
        }

        return [];
    }
}
