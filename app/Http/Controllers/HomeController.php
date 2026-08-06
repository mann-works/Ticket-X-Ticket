<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke()
    {
        $eventslatest = Event::with('categories', 'organizer', 'tickets')->orderBy('created_at', 'asc')->limit(12)->get();
        $eventsstart = Event::with('categories', 'organizer', 'tickets')->orderBy('start_date', 'asc')->limit(12)->get();
        $ads = Advertisement::latest()->get();
        return view('home', compact('eventslatest', 'eventsstart', 'ads'));
    }
}
