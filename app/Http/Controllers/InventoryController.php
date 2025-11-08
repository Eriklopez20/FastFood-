<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();

        $totalProducts = $products->count();
        $totalValue = $products->sum(fn($p) => $p->price * $p->stock);

        return view('inventory.index', compact('products', 'totalProducts', 'totalValue'));
    }

    public function manage()
    {
        $products = Product::with('category')->orderBy('name')->get();
        return view('inventory.manage', compact('products'));
    }

    public function update(Request $request)
    {
        foreach ($request->stocks as $id => $stock) {
            Product::where('id', $id)->update(['stock' => (int)$stock]);
        }

        return redirect()->route('inventory.index')
            ->with('success', 'Inventario actualizado correctamente.');
    }
}
