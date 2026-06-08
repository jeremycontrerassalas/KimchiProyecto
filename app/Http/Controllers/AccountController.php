<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function show(Request $request)
    {
        $tab = $request->query('tab', 'login');

        if (! in_array($tab, ['login', 'register', 'forgot'])) {
            $tab = 'login';
        }

        return view('pages.account', [
            'tab' => $tab,
        ]);
    }
}
