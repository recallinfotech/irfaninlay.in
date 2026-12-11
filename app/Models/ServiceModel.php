<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table         = 'services';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'slug',
        'title',
        'summary',
        'description',
        'deliverables',
        'turnaround',
        'icon_name',
        'sort_order',
        'is_active',
    ];

    public function getActiveServices(?int $limit = null): array
    {
        $builder = $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC');

        $rows = $limit ? $builder->findAll($limit) : $builder->findAll();

        foreach ($rows as &$row) {
            $row['deliverables_list'] = self::decodeDeliverables($row['deliverables'] ?? '');
        }

        return $rows;
    }

    public static function decodeDeliverables(?string $raw): array
    {
        if (! $raw) {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return array_values(array_filter(array_map('strval', $decoded)));
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
    }
}
