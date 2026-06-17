<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

        $query = Event::with(['category', 'organizer'])
            ->where('date_time', '>=', now())
            ->orderBy('date_time');

        if ($request->filled('categoria')) {
            $query->whereHas('category', fn ($q) => $q->where('id', $request->integer('categoria')));
        }

        $events = $query->get();

        return view('home', compact('events', 'categories'));
    }
}
