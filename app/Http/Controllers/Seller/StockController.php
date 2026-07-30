<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Stock;
use Inertia\Inertia;
use Inertia\Response;

class StockController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Seller/Stock/Index', [
            'stock' => Stock::with('product')
                ->where('store_id', auth()->user()->store_id)
                ->get(),
        ]);
    }
}
