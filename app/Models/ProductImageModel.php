<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductImageModel extends Model
{
    protected $table         = 'product_images';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'product_id',
        'url',
        'alt',
        'caption',
        'is_primary',
        'sort_order',
        'created_at',
    ];
}
