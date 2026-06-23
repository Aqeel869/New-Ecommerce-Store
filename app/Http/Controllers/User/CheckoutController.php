<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::getContent();
        
        if ($cartItems->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        return view('user.checkout', [
            'cartItems' => $cartItems,
            'subtotal' => Cart::getSubTotal(),
            'total' => Cart::getTotal(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'billing_address' => 'required|string|max:500',
        ]);

        $cartItems = Cart::getContent();

        if ($cartItems->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        DB::beginTransaction();

        try {
           
            $user = $this->getOrCreateUser($request);

            $order = Order::create([
                'user_id' => $user->id, 
                'subtotal' => Cart::getSubTotal(),
                'tax' => 0,
                'shipping' => 0,
                'total' => Cart::getTotal(),
                'status' => 'pending',
                'payment_status' => 'unpaid', 
                'shipping_address' => "Name: {$request->name}\nEmail: {$request->email}\nPhone: {$request->phone}\nAddress: {$request->shipping_address}",
                'billing_address' => $request->billing_address,
                'phone' => $request->phone,
            ]);

            foreach ($cartItems as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => (int) explode('-', (string)$item->id)[0],
                    'product_name' => $item->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->price * $item->quantity,
                ]);
            }

            Cart::clear();
            DB::commit();

            session(['last_order_id' => $order->id]);

            return redirect()->route('order.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', 'Error: ' . $e->getMessage());
        }
    }


    private function getOrCreateUser(Request $request): User
    {
        
        if (Auth::check()) {
            return Auth::user();
        }

        $user = User::where('email', $request->email)->first();

        if ($user) {
          
            $user->update([
                'name' => $request->name,
            ]);
            return $user;
        }

        
        return User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make(uniqid()),
        ]);
    }

    public function success($orderId)
    {
        $order = Order::with('details')->findOrFail($orderId);

        if (session('last_order_id') != $order->id) {
            abort(403);
        }

        session()->forget('last_order_id');

        return view('user.order-success', compact('order'));
    }

    public function show($orderId)
    {
        $order = Order::with(['details.product'])->findOrFail($orderId);
        return view('user.order-detail', compact('order'));
    }
}