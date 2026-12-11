<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryItemModel extends Model
{
    protected $table         = 'gallery_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title',
        'category',
        'media_type',
        'image',
        'video_url',
        'duration',
        'aspect_class',
        'description',
        'linked_product_slug',
        'sort_order',
        'is_active',
    ];

    public const CATEGORIES = [
        'Videos & Artisans',
        'Marble Flooring',
        'Woodcraft',
        'Marble Inlay',
        'Metalcraft',
    ];

    public function getActiveGallery(?string $category = null, ?int $limit = null): array
    {
        $builder = $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC');

        if ($category && $category !== 'All') {
            $builder->where('category', $category);
        }

        return $limit ? $builder->findAll($limit) : $builder->findAll();
    }
}
