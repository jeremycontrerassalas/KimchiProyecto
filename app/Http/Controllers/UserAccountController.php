<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\StoresPublicUploads;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserAccountController extends Controller
{
    use StoresPublicUploads;

    public function index()
    {
        $user = auth()->user();

        if ($user->role !== 0) {
            abort(403);
        }

        $favoriteProducts = Product::latest()->take(4)->get();

        $recentOrders = [
            [
                'order_number' => 'KIM-4531',
                'placed_at' => now()->subDays(2)->format('d/m/Y'),
                'items' => ['Kimchi ramen', 'Bao de cerdo', 'Gyozas'],
                'total' => 38.90,
                'status' => 'En preparación',
                'badge' => 'warning',
            ],
            [
                'order_number' => 'KIM-4418',
                'placed_at' => now()->subDays(8)->format('d/m/Y'),
                'items' => ['Pollo frito coreano', 'Aros de cebolla'],
                'total' => 29.40,
                'status' => 'Entregado',
                'badge' => 'success',
            ],
            [
                'order_number' => 'KIM-4386',
                'placed_at' => now()->subDays(13)->format('d/m/Y'),
                'items' => ['Bibimbap vegano'],
                'total' => 18.75,
                'status' => 'Entregado',
                'badge' => 'success',
            ],
        ];

        $stats = [
            'orders' => count($recentOrders),
            'favorites' => $favoriteProducts->count(),
            'last_order' => $recentOrders[0]['placed_at'] ?? now()->format('d/m/Y'),
            'spent' => number_format(collect($recentOrders)->sum(fn ($order) => $order['total']), 2),
        ];

        return view('pages.account', compact('user', 'favoriteProducts', 'recentOrders', 'stats'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        if ($user->role !== 0) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'profile_photo' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->filled('password')) {
            $data['password'] = $data['password'];
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $this->storePublicUpload($request->file('profile_photo'), 'profiles');
        }

        $user->update($data);

        return back()->with('success', 'Tus datos se actualizaron correctamente.');
    }
}
