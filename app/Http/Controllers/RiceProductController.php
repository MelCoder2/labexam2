<?php
// app/Http/Controllers/RiceProductController.php
namespace App\Http\Controllers;

use App\Models\RiceProduct;
use Illuminate\Http\Request;

class RiceProductController extends Controller
{
    public function index()
    {
        $riceProducts = RiceProduct::orderBy('created_at', 'desc')->get();
        return view('rice-products.index', compact('riceProducts'));
    }

    public function create()
    {
        return view('rice-products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        RiceProduct::create($validated);
        return redirect()->route('rice-products.index')->with('success', 'Rice product added successfully!');
    }

    public function edit(RiceProduct $riceProduct)
    {
        return view('rice-products.edit', compact('riceProduct'));
    }

    public function update(Request $request, RiceProduct $riceProduct)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        $riceProduct->update($validated);
        return redirect()->route('rice-products.index')->with('success', 'Rice product updated successfully!');
    }

    public function destroy(RiceProduct $riceProduct)
    {
        $riceProduct->delete();
        return redirect()->route('rice-products.index')->with('success', 'Rice product deleted successfully!');
    }
}