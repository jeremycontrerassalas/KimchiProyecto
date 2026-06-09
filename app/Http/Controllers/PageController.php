<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function gallery()
    {
        return view('pages.gallery', [
            'galleryItems' => Gallery::latest()->get(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function faq()
    {
        return view('pages.faq');
    }
}
