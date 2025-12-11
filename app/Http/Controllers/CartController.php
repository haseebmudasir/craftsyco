<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $price = (float) str_replace(['Rs.', ',', ' '], '', $item['price']);
            $total += $price * $item['qty'];
        }

        return view('pages.cart', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $cart = session()->get('cart', []);
        $name = $request->input('name');
        $price = $request->input('price');
        $image = $request->input('image');
        $quantity = (int) $request->input('qty', 1);

        if (isset($cart[$name])) {
            $cart[$name]['qty'] += $quantity;
        } else {
            $cart[$name] = [
                'name' => $name,
                'price' => $price,
                'qty' => $quantity,
                'image' => $image,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', $name . ' added to cart successfully!');
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        $name = $request->input('name');
        $action = $request->input('action');

        if (isset($cart[$name])) {
            if ($action === 'increment') {
                $cart[$name]['qty'] += 1;
            } elseif ($action === 'decrement' && $cart[$name]['qty'] > 1) {
                $cart[$name]['qty'] -= 1;
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index');
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        $name = $request->input('name');

        if (isset($cart[$name])) {
            unset($cart[$name]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index');
    }

    // ✅ Checkout Page
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('success', 'Your cart is empty.');
        }

        // Calculate total price
        $total = 0;
        foreach ($cart as $item) {
            $price = (int) filter_var($item['price'], FILTER_SANITIZE_NUMBER_INT);
            $total += $price * $item['qty'];
        }

        // Get user info (session or logged in)
        $user = auth()->user();
        $userInfo = session('userInfo', []);

        if ($user && empty($userInfo)) {
            $userInfo = [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => '',
                'address' => '',
                'payment' => '',
            ];
        }

        return view('pages.checkout', compact('cart', 'total', 'userInfo'));
    }

    // ✅ Complete checkout
    public function completeCheckout(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'payment' => 'required|string|in:COD,Card,Online Banking',
        ]);

        // Calculate total
        $total = 0;
        foreach ($cart as $item) {
            $price = (int) filter_var($item['price'], FILTER_SANITIZE_NUMBER_INT);
            $total += $price * $item['qty'];
        }

        // Save order details in session for confirmation page
        $orderData = [
            'order_id' => 'ORD-' . time() . '-' . rand(1000, 9999),
            'customer' => $data,
            'items' => $cart,
            'total' => $total,
            'date' => now()->format('Y-m-d H:i:s'),
        ];

        session(['order' => $orderData]);
        session(['userInfo' => $data]);

        // Clear cart after order is placed
        session()->forget('cart');

        return redirect()->route('order.confirmation')->with('success', 'Order placed successfully!');
    }

    public function orderConfirmation()
    {
        $order = session()->get('order');
        
        if (!$order) {
            return redirect()->route('home')->with('error', 'No order found.');
        }

        return view('pages.order-confirmation', compact('order'));
    }
    public function saveDashboardInfo(Request $request)
    {
        // Store the user's details in session since no DB yet
        session([
            'dashboard_info' => [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'payment' => $request->payment,
            ]
        ]);

        // Redirect back with success message
        return redirect()->back()->with('success', 'Dashboard information saved successfully!');
    }

}
