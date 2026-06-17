<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    public function show(Event $event): View
    {
        $event->load(['category', 'organizer']);

        $isRegistered = auth()->check() && auth()->user()->isRegisteredIn($event);

        return view('events.show', compact('event', 'isRegistered'));
    }
}
