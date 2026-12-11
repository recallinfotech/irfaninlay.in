<?php

namespace App\Models;

use CodeIgniter\Model;

class BannerModel extends Model
{
    protected $table         = 'banners';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'eyebrow',
        'title',
        'subtitle',
        'image',
        'image_alt',
        'primary_btn_text',
        'primary_btn_link',
        'secondary_btn_text',
        'secondary_btn_link',
        'sort_order',
        'is_active',
    ];

    public function getActiveBanners(): array
    {
        return $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
