<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('homepagina');
    }

    public function overMij(): View
    {
        return view('over-mij');
    }

    public function skibidi(): View
    {
        return view('skibidi');
    }

    public function welkom(string $naam): View
    {
        return view('welkom-naam', [
            'naam' => $naam,
        ]);
    }
}
