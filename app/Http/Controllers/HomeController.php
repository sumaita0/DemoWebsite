<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Sample blog data
        $blogs = collect([
            (object)[
                'title' => 'AC Foam Wash',
                'excerpt' => 'Step by step AC cleaning tutorial.',
                
                'link' => 'https://youtu.be/jrtW44C7aFU'
            ],
            (object)[
                'title' => 'Home Cleaning Tips',
                'excerpt' => 'Tips for deep cleaning your home.',
               
                'link' => 'https://youtu.be/RqHD8bNZ-BE?si=1DB2XjK-iCrZnyMP'
            ],
            (object)[
                'title' => 'Electrical Maintenance',
                'excerpt' => 'Keep your home electrical safe.',
                
                'link' => 'https://youtu.be/RqHD8bNZ-BE?si=1DB2XjK-iCrZnyMP'
            ],
            
        ]);

        // You also need your services collection for the home page
        $services = \App\Models\Service::where('is_active', true)->get();
        $clients = \App\Models\Client::all();
        return view('home', compact('services', 'blogs', 'clients'));
    }
}
