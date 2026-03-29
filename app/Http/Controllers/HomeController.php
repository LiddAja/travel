<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)
            ->orderBy('departure_date')
            ->take(6)
            ->get();

        return view('home', compact('packages'));
    }
}
