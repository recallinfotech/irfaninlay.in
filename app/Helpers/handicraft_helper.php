<?php

if (! function_exists('asset_url')) {
    function asset_url(?string $path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $path) || strpos($path, 'data:') === 0) {
            return $path;
        }

        return base_url(ltrim($path, '/'));
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(string $number, string $message): string
    {
        $clean = preg_replace('/[^\d]/', '', $number);

        return 'https://wa.me/' . $clean . '?text=' . rawurlencode($message);
    }
}

if (! function_exists('whatsapp_general_url')) {
    function whatsapp_general_url(string $number, string $brandName = 'Irfan Handicrafts'): string
    {
        $message = "Hello {$brandName}, I would like to explore your handcrafted collection and discuss an enquiry.";

        return whatsapp_url($number, $message);
    }
}

if (! function_exists('whatsapp_product_url')) {
    function whatsapp_product_url(string $number, string $productName, string $sku = '', string $brandName = 'Irfan Handicrafts'): string
    {
        $skuSuffix = $sku !== '' ? " (Ref: {$sku})" : '';
        $message   = "Hello {$brandName}, I am interested in {$productName}{$skuSuffix}. Please share more details and pricing.";

        return whatsapp_url($number, $message);
    }
}

if (! function_exists('whatsapp_service_url')) {
    function whatsapp_service_url(string $number, string $serviceTitle, string $brandName = 'Irfan Handicrafts'): string
    {
        $message = "Hello {$brandName}, I would like to enquire about your \"{$serviceTitle}\" service. Please let me know how we can discuss requirements.";

        return whatsapp_url($number, $message);
    }
}

if (! function_exists('slugify_text')) {
    function slugify_text(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        $text = trim((string) $text, '-');

        return $text !== '' ? $text : 'item-' . time();
    }
}

if (! function_exists('service_icon_svg')) {
    function service_icon_svg(string $iconName, string $class = 'w-5 h-5'): string
    {
        $icons = [
            'Compass' => '<svg class="' . esc($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>',
            'Hammer' => '<svg class="' . esc($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 12-8.5 8.5c-.83.83-2.17.83-3 0 0 0 0 0 0 0a2.12 2.12 0 0 1 0-3L12 9"/><path d="M17.64 15 22 10.64"/><path d="m20.91 11.7-1.25-1.25c-.6-.6-.93-1.4-.93-2.25v-.86L16.01 4.6a5.56 5.56 0 0 0-3.94-1.64H9l.92.82A6.18 6.18 0 0 1 12 8.4v1.56l2 2h2.47l2.26 1.91"/></svg>',
            'PenTool' => '<svg class="' . esc($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19 7-7 3 3-7 7-3-3z"/><path d="m18 13-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="m2 2 7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>',
            'Sparkles' => '<svg class="' . esc($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/><path d="M5 3v4"/><path d="M19 17v4"/><path d="M3 5h4"/><path d="M17 19h4"/></svg>',
            'PackageCheck' => '<svg class="' . esc($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 16 2 2 4-4"/><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/><path d="m7.5 4.27 9 5.15"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/></svg>',
        ];

        return $icons[$iconName] ?? $icons['Hammer'];
    }
}
