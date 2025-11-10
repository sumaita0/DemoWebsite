<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        // $cart is now ['service_id' => quantity, ...]
        $services = Service::whereIn('id', array_keys($cart))->get();
        return view('cart.index', compact('services', 'cart'));
    }

    public function add(Request $request)
    {
        $serviceId = $request->input('service_id');
        $cart = session()->get('cart', []);

        if(isset($cart[$serviceId])) {
            $cart[$serviceId] += 1; // increase quantity
        } else {
            $cart[$serviceId] = 1; // first time
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Service added to cart!');
    }

    public function remove(Request $request, $serviceId)
{
    $cart = session()->get('cart', []);

    if(isset($cart[$serviceId])) {
        unset($cart[$serviceId]);
        session()->put('cart', $cart);
    }

    return redirect()->route('cart.index')->with('success', 'Service removed from cart!');
}
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }
}
