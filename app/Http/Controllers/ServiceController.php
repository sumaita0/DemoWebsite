<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');
        $services = Service::where('is_active', true)
            ->when($query, function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%");
            })
            ->get();

        return view('services.index', compact('services', 'query'));
    }

    public function show($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        return view('services.show', compact('service'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $services = Service::where('title', 'like', "%{$query}%")->get();
        return view('services.index', compact('services', 'query'));
    }
}
