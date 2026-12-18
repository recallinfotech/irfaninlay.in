<?php

namespace App\Models;

use CodeIgniter\Model;

class SiteSettingModel extends Model
{
    protected $table         = 'site_settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'setting_name',
        'brand_name',
        'logo',
        'tagline',
        'site_url',
        'whatsapp_number',
        'phone_display',
        'email',
        'address_line1',
        'address_line2',
        'city_state_pin',
        'country',
        'workshop_hours',
        'google_maps_embed_url',
        'google_maps_link',
        'instagram_url',
        'facebook_url',
        'pinterest_url',
        'linkedin_url',
        'footer_about',
        'meta_title',
        'meta_description',
        'default_og_image',
        'is_active',
    ];

    public function getActiveSettings(): array
    {
        $row = $this->where('is_active', 1)->orderBy('id', 'ASC')->first();
        if (! $row) {
            $row = $this->orderBy('id', 'ASC')->first();
        }

        return $row ?: [
            'brand_name'            => 'Irfan Handicrafts',
            'logo'                  => '',
            'tagline'               => 'Crafted with Tradition, Designed for Elegance',
            'site_url'              => 'https://irfanhandicrafts.com',
            'whatsapp_number'       => '919720658144',
            'phone_display'         => '+91 97206 58144',
            'email'                 => 'irfankhan.marble@gmail.com',
            'address_line1'         => 'Tajnagri Phase 2',
            'address_line2'         => '',
            'city_state_pin'        => 'Agra, Uttar Pradesh',
            'country'               => 'India',
            'workshop_hours'        => 'Monday – Saturday, 10:00 AM – 7:00 PM IST',
            'google_maps_embed_url' => 'https://www.openstreetmap.org/export/embed.html?bbox=78.005%2C27.145%2C78.065%2C27.185&layer=mapnik',
            'google_maps_link'      => 'https://maps.google.com/?q=Tajnagri+Phase+2+Agra+Uttar+Pradesh+India',
            'instagram_url'         => 'https://instagram.com',
            'facebook_url'          => 'https://facebook.com',
            'pinterest_url'         => 'https://pinterest.com',
            'linkedin_url'          => 'https://linkedin.com',
            'footer_about'          => 'Preserving generations of Indian woodcarving, Makrana marble Pietra Dura inlay, and Moradabad metalcraft.',
            'meta_title'            => 'Irfan Handicrafts — Bespoke Makrana Marble Flooring, Woodcraft & Brassware',
            'meta_description'      => 'Discover custom Makrana marble floor inlays, hand-carved wooden heirlooms, and antique brassware from Irfan Handicrafts.',
            'default_og_image'      => 'assets/images/hero_irfan_handicrafts_1794927491131.jpg',
        ];
    }
}
