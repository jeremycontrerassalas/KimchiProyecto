<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('status', true);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        return view('pages.menu', [
            'categories' => Category::where('status', true)->orderBy('name')->get(),
            'products' => $query->latest()->paginate(12)->withQueryString(),
            'search' => $request->string('search')->toString(),
            'selectedCategory' => $request->integer('category'),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->status, 404);

        $product->load('category');

        return view('pages.product-detail', [
            'product' => $product,
            'relatedProducts' => Product::where('status', true)
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->getKey())
                ->latest()
                ->take(4)
                ->get(),
        ]);
    }
}
