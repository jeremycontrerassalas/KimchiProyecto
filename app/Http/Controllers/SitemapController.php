<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $pages = [
            url('/'),
            url('/nosotros'),
            url('/menu'),
            url('/galeria'),
            url('/contacto'),
            url('/faq'),
        ];

        return response()
            ->view('sitemap.xml', [
                'pages' => $pages,
                'products' => Product::where('status', true)->latest()->get(['slug', 'updated_at']),
            ])
            ->header('Content-Type', 'application/xml');
    }
}
