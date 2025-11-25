<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        return Package::paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'status' => 'nullable|string'
        ]);
        $package = Package::create($data);
        return response()->json($package, 201);
    }

    public function show(Package $package)
    {
        return $package;
    }

    public function update(Request $request, Package $package)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'status' => 'nullable|string'
        ]);
        $package->update($data);
        return $package;
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return response()->noContent();
    }
}

