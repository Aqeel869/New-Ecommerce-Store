<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
   
    public function index()
    {
        $orders = Order::with('user', 'details')
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

  
    public function show(string $id)
    {
    
        $order = Order::with(['user', 'details.product'])
            ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

   
    public function updateStatus(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status'         => 'nullable|in:pending,processing,completed,cancelled',
            'payment_status' => 'nullable|in:paid,unpaid,refunded',
        ]);

        if ($request->has('status')) {
            $order->status = $request->status;
        }

        if ($request->has('payment_status')) {
            $order->payment_status = $request->payment_status;
        }

        $order->save();

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Order status updated successfully.');
    }
}