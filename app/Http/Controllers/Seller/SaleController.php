<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class SaleController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Seller/Sales/Index', [
            'sales' => Sale::with('product')
                ->where('store_id', auth()->user()->store_id)
                ->latest()
                ->get(),
            'stock' => Stock::with('product')
                ->where('store_id', auth()->user()->store_id)
                ->where('quantity', '>', 0)
                ->get(),
        ]);
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $storeId = auth()->user()->store_id;

        DB::transaction(function () use ($data, $storeId) {
            $stock = Stock::where('store_id', $storeId)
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
                'store_id' => $storeId,
                'product_id' => $data['product_id'],
                'seller_id' => auth()->id(),
                'quantity' => $data['quantity'],
            ]);
        });

        return back();
    }
}
