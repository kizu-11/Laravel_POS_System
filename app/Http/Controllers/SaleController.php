<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['product', 'customer', 'staff'])
            ->latest()
            ->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();
        $customers = Customer::orderBy('full_name')->get();

        return view('sales.create', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ]);

        $sale = DB::transaction(function () use ($data): Sale {
            $product = Product::query()->lockForUpdate()->findOrFail($data['product_id']);

            if (! $product->is_active) {
                throw ValidationException::withMessages([
                    'product_id' => 'This product is archived and cannot be sold.',
                ]);
            }

            if ($data['quantity'] > $product->stock_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Only {$product->stock_quantity} units are currently in stock.",
                ]);
            }

            $total = round((float) $product->price * $data['quantity'], 2);

            if ($total > 99999999.99) {
                throw ValidationException::withMessages([
                    'quantity' => 'The sale total exceeds the maximum supported amount.',
                ]);
            }

            $product->stock_quantity -= $data['quantity'];
            $product->save();

            return Sale::create([
                'product_id' => $product->id,
                'customer_id' => $data['customer_id'] ?? null,
                'sold_by' => auth()->id(),
                'quantity' => $data['quantity'],
                'total_price' => number_format($total, 2, '.', ''),
            ]);
        });

        return redirect()->route('sales.index')->with(
            'success',
            'Sale recorded. Total: ₱'.number_format((float) $sale->total_price, 2)
        );
    }
}
