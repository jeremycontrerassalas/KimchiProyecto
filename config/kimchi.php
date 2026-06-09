<?php

return [
    'company_name' => env('KIMCHI_COMPANY_NAME', 'Kimchi Foods'),
    'logo' => env('KIMCHI_LOGO', 'assets/images/kimchi-logo.png'),
    'whatsapp' => env('KIMCHI_WHATSAPP', '+51999999999'),
    'address' => env('KIMCHI_ADDRESS', 'Av. Principal 123, Lima'),
    'email' => env('KIMCHI_EMAIL', 'hola@kimchifoods.com'),
    'facebook' => env('KIMCHI_FACEBOOK', 'https://facebook.com/kimchifoods'),
    'instagram' => env('KIMCHI_INSTAGRAM', 'https://instagram.com/kimchifoods'),
    'opening_hours' => env('KIMCHI_OPENING_HOURS', 'Lunes a Domingo: 11:00 - 22:00'),
    'seo' => [
        'title' => env('KIMCHI_SEO_TITLE', 'Kimchi Foods | Ramen, Corndogs y Street Food Coreana'),
        'description' => env('KIMCHI_SEO_DESCRIPTION', 'Kimchi Foods ofrece ramen, corndogs y street food coreana con pedidos rápidos por WhatsApp.'),
        'image' => env('KIMCHI_SEO_IMAGE', '/assets/images/og-image.svg'),
    ],
];
