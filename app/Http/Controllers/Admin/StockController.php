<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Store;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StockController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Stock/Index', [
            'stock' => Stock::with(['store', 'product'])
                ->orderBy('store_id')
                ->get(),
            'stores' => Store::orderBy('name')->get(['id', 'name']),
            'products' => Product::orderBy('name')->get(['id', 'name', 'sku']),
        ]);
    }

    public function incoming(Request $request): \Illuminate\Http\RedirectResponse
    {
        $data = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $stock = Stock::firstOrNew([
            'store_id' => $data['store_id'],
            'product_id' => $data['product_id'],
        ]);

        $stock->quantity = $stock->quantity + $data['quantity'];
        $stock->save();

        return back();
    }
}
