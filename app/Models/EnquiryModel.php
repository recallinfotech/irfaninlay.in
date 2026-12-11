<?php

namespace App\Models;

use CodeIgniter\Model;

class EnquiryModel extends Model
{
    protected $table         = 'enquiries';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'reference_code',
        'name',
        'email',
        'mobile',
        'subject',
        'message',
        'product_slug',
        'status',
        'admin_notes',
    ];

    public function generateReferenceCode(): string
    {
        return 'ENQ-' . substr((string) time(), -4) . random_int(10, 99);
    }
}
