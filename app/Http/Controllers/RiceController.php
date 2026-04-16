<?php

namespace App\Http\Controllers;

use App\Models\RiceProduct;
use Illuminate\Http\Request;

class RiceController extends Controller
{
    public function index()
    {
        $riceProducts = RiceProduct::all();
        return view('rice.index', compact('riceProducts'));
    }

    public function create()
    {
        return view('rice.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        RiceProduct::create($request->all());

        return redirect()->route('rice.index')->with('success', 'Rice product created successfully.');
    }

    public function show(RiceProduct $rice)
    {
        return view('rice.show', compact('rice'));
    }

    public function edit(RiceProduct $rice)
    {
        return view('rice.edit', compact('rice'));
    }

    public function update(Request $request, RiceProduct $rice)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $rice->update($request->all());

        return redirect()->route('rice.index')->with('success', 'Rice product updated successfully.');
    }

    public function destroy(RiceProduct $rice)
    {
        $rice->delete();
        return redirect()->route('rice.index')->with('success', 'Rice product deleted successfully.');
    }
}
