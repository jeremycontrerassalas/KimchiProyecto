<?php

return [
    'company_name' => env('KIMCHI_COMPANY_NAME', 'Kimchi Foods'),
    'logo' => env('KIMCHI_LOGO', 'assets/images/logo.svg'),
    'whatsapp' => env('KIMCHI_WHATSAPP', '+56963057974'),
    'address' => env('KIMCHI_ADDRESS', 'Av la montaña 2528, local 16, Valle grande.'),
    'email' => env('KIMCHI_EMAIL', 'hola@kimchifoods.com'),
    'facebook' => env('KIMCHI_FACEBOOK', 'https://facebook.com/kimchifoods'),
    'instagram' => env('KIMCHI_INSTAGRAM', 'https://instagram.com/kimchifoods'),
    'opening_hours' => env('KIMCHI_OPENING_HOURS', 'De Lunes a Domingo desde las 9:30-22:30.'),
    'seo' => [
        'title' => env('KIMCHI_SEO_TITLE', 'Kimchi Foods | Ramen, Corndogs y Street Food Coreana'),
        'description' => env('KIMCHI_SEO_DESCRIPTION', 'Kimchi Foods ofrece ramen, corndogs y street food coreana con pedidos rápidos por WhatsApp.'),
        'image' => env('KIMCHI_SEO_IMAGE', '/assets/images/og-image.svg'),
    ],
];
