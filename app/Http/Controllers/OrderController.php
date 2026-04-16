<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RiceProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['riceProduct', 'user', 'payment'])->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $riceProducts = RiceProduct::where('stock_quantity', '>', 0)->get();
        return view('orders.create', compact('riceProducts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rice_product_id' => 'required|exists:rice_products,id',
            'quantity' => 'required|numeric|min:0.1',
        ]);

        $rice = RiceProduct::findOrFail($request->rice_product_id);
        
        if ($rice->stock_quantity < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        $totalAmount = $rice->price_per_kg * $request->quantity;

        $order = Order::create([
            'user_id' => Auth::id(),
            'rice_product_id' => $request->rice_product_id,
            'quantity' => $request->quantity,
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        $rice->stock_quantity -= $request->quantity;
        $rice->save();

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load(['riceProduct', 'user', 'payment']);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('orders.index')->with('success', 'Order status updated successfully.');
    }
}
