<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(): View
    {
        $registrations = auth()->user()
            ->registrations()
            ->wherePivot('status', 'Confirmada')
            ->with('category')
            ->orderByDesc('event_user.created_at')
            ->paginate(10);

        return view('registrations.index', compact('registrations'));
    }

    public function store(Event $event): RedirectResponse
    {
        $user = auth()->user();

        if (! $user->isParticipant()) {
            abort(403, 'Organizadores não podem se inscrever em eventos.');
        }

        if ($user->isRegisteredIn($event)) {
            return back()->with('error', 'Você já está inscrito neste evento.');
        }

        if ($event->isFull()) {
            return back()->with('error', 'Vagas Esgotadas.');
        }

        $ticketCode = $this->generateUniqueTicketCode();

        $user->registrations()->attach($event->id, [
            'ticket_code' => $ticketCode,
            'status' => 'Confirmada',
        ]);

        return back()->with('success', "Ingresso gerado com sucesso! Seu código: {$ticketCode}");
    }

    public function destroy(Event $event): RedirectResponse
    {
        $user = auth()->user();

        if (! $user->isRegisteredIn($event)) {
            return back()->with('error', 'Você não possui inscrição ativa neste evento.');
        }

        $user->registrations()->detach($event->id);

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Inscrição cancelada. Seu ingresso foi invalidado.');
    }

    private function generateUniqueTicketCode(): string
    {
        do {
            $code = strtoupper(Str::random(10));
        } while (
            DB::table('event_user')->where('ticket_code', $code)->exists()
        );

        return $code;
    }
}
