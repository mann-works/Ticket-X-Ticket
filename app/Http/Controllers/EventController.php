<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\EventRequest;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $events = Event::where('user_id', Auth::id())->get();
        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('events.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EventRequest $request): RedirectResponse
    {
        // dd($request);
        if ($request->hasFile('image')) {

            $data = $request->all();
            $data['image'] = Storage::putFile('events', $request->file('image'));
            $data['user_id'] = Auth::id();
            $data['slug'] = Str::slug($request->name);
            $event = Event::create($data);
            if ($request->has('tickets')) {
                foreach ($request->tickets as $ticketData) {
                    $ticketData = [
                        'event_id' => $event->id,
                        'description' => $ticketData['description'],
                        'name' => $ticketData['name'],
                        'price' => $ticketData['price'],
                        'quantity' => $ticketData['quantity'],
                    ];
                    // dd($ticketData);
                    Ticket::create($ticketData);
                }
            }
            return to_route('events.index');
        } else {
            return back();
        }

        // Generate tickets

    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event): View
    {
        $categories = Category::all();
        return view('events.edit', compact('categories', 'event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventRequest $request, Event $event)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            Storage::delete($event->image);
            $data['image'] = Storage::putFile('events', $request->file('image'));
            $data['slug'] = Str::slug($request->name);
            $event->update($data);


            return to_route('events.index');
        } else {
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        Storage::delete($event->image);
        $event->delete();
        return to_route('events.index');
    }
}
