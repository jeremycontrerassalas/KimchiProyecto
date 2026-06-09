<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('category')
            ->where('status', true)
            ->where('featured', true)
            ->latest()
            ->take(6)
            ->get();

        return view('pages.home', [
            'featuredProducts' => $featuredProducts,
            'categories' => Category::where('status', true)->orderBy('name')->get(),
            'promotions' => Product::with('category')->where('status', true)->where('featured', true)->latest()->take(3)->get(),
            'testimonials' => Testimonial::latest()->take(6)->get(),
            'galleryItems' => Gallery::latest()->take(6)->get(),
        ]);
    }
}
