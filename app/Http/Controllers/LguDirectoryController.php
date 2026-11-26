<?php

namespace App\Http\Controllers;

use App\Models\Lgu;
use App\Models\Province;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LguDirectoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Lgu::active()->with(['region', 'province']);

        // Search by LGU name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by region
        if ($request->filled('region_id')) {
            $query->where('region_id', $request->region_id);
        }

        // Filter by province
        if ($request->filled('province_id')) {
            $query->where('province_id', $request->province_id);
        }

        $lgus = $query->orderBy('region_id')
            ->orderBy('province_id')
            ->orderBy('sort_order')
            ->paginate(20)
            ->withQueryString();

        $regions = Region::active()->ordered()->get();
        $provinces = Province::active()->ordered()->get();

        return view('lgu.directory', compact('lgus', 'regions', 'provinces'));
    }
}