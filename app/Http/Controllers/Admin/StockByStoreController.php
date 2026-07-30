<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stock;
use App\Models\Store;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StockByStoreController extends Controller
{
    public function index(Request $request): Response
    {
        $storeId = $request->integer('store_id') ?: null;

        return Inertia::render('Admin/StockByStore/Index', [
            'stores' => Store::orderBy('name')->get(['id', 'name']),
            'stock' => $storeId
                ? Stock::with('product')->where('store_id', $storeId)->orderBy('id')->get()
                : [],
            'selectedStoreId' => $storeId,
        ]);
    }
}
