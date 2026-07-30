<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Stock;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class SaleController extends Controller
{
    public function index(Request $request): Response
    {
        $sales = Sale::with(['store', 'product', 'seller'])
            ->when($request->integer('store_id'), fn ($query, $storeId) => $query->where('store_id', $storeId))
            ->when($request->integer('product_id'), fn ($query, $productId) => $query->where('product_id', $productId))
            ->latest()
            ->get();

        return Inertia::render('Admin/Sales/Index', [
            'sales' => $sales,
            'stores' => Store::orderBy('name')->get(['id', 'name']),
            'products' => Product::orderBy('name')->get(['id', 'name', 'sku']),
            'stock' => Stock::with('product')->where('quantity', '>', 0)->get(),
            'filters' => $request->only(['store_id', 'product_id']),
        ]);
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $data = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($data) {
            $stock = Stock::where('store_id', $data['store_id'])
                ->where('product_id', $data['product_id'])
                ->lockForUpdate()
                ->first();

            if (! $stock || $stock->quantity < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Недостаточно товара на складе.',
                ]);
            }

            $stock->decrement('quantity', $data['quantity']);

            Sale::create([
                'store_id' => $data['store_id'],
                'product_id' => $data['product_id'],
                'seller_id' => auth()->id(),
                'quantity' => $data['quantity'],
            ]);
        });

        return back();
    }
}
