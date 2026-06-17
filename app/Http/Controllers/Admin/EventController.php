<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Event::class, 'event');
    }

    public function index(): View
    {
        $events = Event::where('user_id', auth()->id())
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.events.create', compact('categories'));
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['banner']);

        $data['user_id'] = auth()->id();
        $data['banner_path'] = $this->storeBanner($request->file('banner'));

        Event::create($data);

        return redirect()
            ->route('admin.eventos.index')
            ->with('success', 'Evento cadastrado com sucesso!');
    }

    public function edit(Event $event): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $data = $request->validated();
        unset($data['banner']);

        if ($request->hasFile('banner')) {
            $this->deleteBanner($event->banner_path);
            $data['banner_path'] = $this->storeBanner($request->file('banner'));
        }

        $event->update($data);

        return redirect()
            ->route('admin.eventos.index')
            ->with('success', 'Evento atualizado com sucesso!');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        if ($event->hasRegistrations()) {
            return back()->with(
                'error',
                'Não é possível excluir um evento com participantes inscritos. Cancele as inscrições antes ou entre em contato com o suporte.'
            );
        }

        $this->deleteBanner($event->banner_path);
        $event->delete();

        return redirect()
            ->route('admin.eventos.index')
            ->with('success', 'Evento excluído com sucesso!');
    }

    private function storeBanner($file): string
    {
        $filename = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();

        return $file->storeAs('banners', $filename, 'public');
    }

    private function deleteBanner(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
