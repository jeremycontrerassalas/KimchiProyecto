<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index', [
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
            'totalTestimonials' => Testimonial::count(),
            'totalContacts' => Contact::count(),
            'totalUsers' => User::count(),
            'latestProducts' => Product::latest()->take(5)->get(),
            'latestUsers' => User::latest()->take(5)->get(),
            'latestGallery' => Gallery::latest()->take(5)->get(),
            'latestContacts' => Contact::latest()->take(5)->get(),
        ]);
    }
}
