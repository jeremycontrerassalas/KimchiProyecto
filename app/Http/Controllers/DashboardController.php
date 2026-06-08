<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()?->role === 1) {
            return redirect()->route('admin.dashboard');
        }

        return view('pages.dashboard', [
            'user' => auth()->user(),
        ]);
    }
}