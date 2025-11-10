<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class BookingController extends Controller
{
    // Show booking form
    public function create(Service $service)
    {
        return view('bookings.create', compact('service'));
    }

    // Handle form submission
    public function store(Request $request, Service $service)
    {
        // Validate input
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            // add other fields if needed
        ]);

        // You can save booking to DB here if you have a Booking model
        // For now, just simulate adding to cart
       $cart = session()->get('cart', []);

        if(isset($cart[$service->id])) {
            $cart[$service->id] += 1;
        } else {
            $cart[$service->id] = 1;
        }

        session()->put('cart', $cart);


        // Redirect to a success page
        return redirect()->route('bookings.success');
    }

    // Success page
    public function success()
    {
        return view('bookings.success');
    }
}
