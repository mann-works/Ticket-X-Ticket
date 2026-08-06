<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class DiscoveryController extends Controller
{
    public function __invoke()
    {
        $events = Event::filter(request(['search', 'category', 'organizer']))->latest()->paginate(8)->withQueryString();

        // dd($events);
        return view('discovery', compact('events'));
    }
}
