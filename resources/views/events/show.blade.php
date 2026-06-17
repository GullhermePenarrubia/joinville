@extends('layouts.app')

@section('title', $event->title . ' — Passaporte.io')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div>
        @if($event->bannerUrl())
            <img src="{{ $event->bannerUrl() }}" alt="{{ $event->title }}"
                 class="rounded-xl shadow-lg w-full max-h-96 object-cover" />
        @else
            <div class="rounded-xl bg-base-300 h-64 flex items-center justify-center text-base-content/40">
                Sem banner
            </div>
        @endif
    </div>

    <div>
        <div class="badge badge-secondary mb-3">{{ $event->category->name }}</div>
        <h1 class="text-3xl font-bold mb-4">{{ $event->title }}</h1>

        <div class="space-y-2 mb-6 text-base-content/80">
            <p><strong>Data:</strong> {{ $event->date_time->format('d/m/Y \à\s H:i') }}</p>
            <p><strong>Local:</strong> {{ $event->location }}</p>
            <p><strong>Organizador:</strong> {{ $event->organizer->name }}</p>
            <p><strong>Vagas:</strong> {{ $event->availableSpots() }} de {{ $event->capacity }} disponíveis</p>
        </div>

        <div class="prose max-w-none mb-8">
            <h3 class="text-lg font-semibold mb-2">Descrição</h3>
            <p class="whitespace-pre-line">{{ $event->description }}</p>
        </div>

        @auth
            @if(auth()->user()->isParticipant())
                @if($isRegistered)
                    <div class="alert alert-success mb-4">
                        <span>Você já está inscrito neste evento!</span>
                    </div>
                    <form action="{{ route('registrations.destroy', $event) }}" method="POST"
                          onsubmit="return confirm('Deseja cancelar sua inscrição?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-error btn-outline">Cancelar Inscrição</button>
                    </form>
                @elseif($event->isFull())
                    <button class="btn btn-disabled" disabled>Vagas Esgotadas</button>
                @else
                    <form action="{{ route('registrations.store', $event) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg">Inscrever-se</button>
                    </form>
                @endif
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Faça login para se inscrever</a>
        @endauth

        <div class="mt-6">
            <a href="{{ route('home') }}" class="btn btn-ghost btn-sm">&larr; Voltar à vitrine</a>
        </div>
    </div>
</div>
@endsection
