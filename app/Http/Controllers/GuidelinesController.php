<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class GuidelinesController extends Controller
{
    public function index(): View
    {
        return view('guidelines');
    }
}