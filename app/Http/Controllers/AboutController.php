<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AboutController extends Controller
{
    public function portal(): View
    {
        return view('about.portal');
    }

    public function ppa(): View
    {
        return view('about.ppa');
    }

    public function plds(): View
    {
        return view('about.plds');
    }
}