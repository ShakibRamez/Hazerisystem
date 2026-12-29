<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'locale' => 'required|in:fa,ps,en',
        ]);

        $request->session()->put('locale', $data['locale']);

        return redirect()->back();
    }
}
