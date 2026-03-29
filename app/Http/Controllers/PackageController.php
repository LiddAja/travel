<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Package::where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('origin', 'like', "%$search%")
                  ->orWhere('destination', 'like', "%$search%");
            });
        }

        if ($request->filled('origin')) {
            $query->where('origin', 'like', '%' . $request->origin . '%');
        }

        $packages = $query->orderBy('departure_date')->paginate(9);

        return view('packages.index', compact('packages'));
    }

    public function show(Package $package)
    {
        abort_if(!$package->is_active, 404);
        return view('packages.show', compact('package'));
    }
}
