<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quote;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'service_id' => 'nullable|integer',
            'message' => 'required|string|max:500',
        ]);

        Quote::create($validated);

        return back()->with('success', 'আপনার অনুরোধ সফলভাবে জমা হয়েছে!');
    }
}
