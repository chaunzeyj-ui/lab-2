<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.riceProduct')->get();
        return view('payments.index', compact('payments'));
    }

    public function create(Order $order)
    {
        $order->load(['riceProduct', 'payment']);
        
        if ($order->payment && $order->payment->payment_status === 'paid') {
            return redirect()->route('payments.index')->with('error', 'Order is already paid.');
        }

        return view('payments.create', compact('order'));
    }

    public function store(Request $request, $order)
    {
        $order = Order::findOrFail($order);
        
        $request->validate([
            'payment_method' => 'required|string|max:255',
        ]);

        $existingPayment = Payment::where('order_id', $order->id)->first();

        if ($existingPayment) {
            $existingPayment->update([
                'amount' => $order->total_amount,
                'payment_status' => 'paid',
                'payment_method' => $request->payment_method,
            ]);
        } else {
            Payment::create([
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'payment_status' => 'paid',
                'payment_method' => $request->payment_method,
            ]);
        }

        $order->update(['status' => 'completed']);

        return redirect()->route('payments.index')->with('success', 'Payment processed successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load('order.riceProduct');
        return view('payments.show', compact('payment'));
    }
}