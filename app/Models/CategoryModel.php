<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'slug',
        'name',
        'description',
        'image',
        'is_spotlight',
        'sort_order',
        'is_active',
    ];

    public function getActiveCategories(): array
    {
        return $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function getSpotlightCategory(): ?array
    {
        return $this->where('is_active', 1)
            ->where('is_spotlight', 1)
            ->orderBy('sort_order', 'ASC')
            ->first();
    }
}
