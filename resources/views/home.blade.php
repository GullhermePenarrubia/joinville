@extends('layouts.app')

@section('title', 'Vitrine de Eventos — Passaporte.io')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold mb-2">Descubra Eventos</h1>
    <p class="text-base-content/70">Encontre experiências incríveis e garanta seu passaporte digital.</p>
</div>

<div class="flex flex-wrap gap-2 mb-8">
    <a href="{{ route('home') }}"
       class="btn btn-sm {{ !request('categoria') ? 'btn-primary' : 'btn-outline' }}">
        Todos
    </a>
    @foreach($categories as $category)
        <a href="{{ route('home', ['categoria' => $category->id]) }}"
           class="btn btn-sm {{ request('categoria') == $category->id ? 'btn-primary' : 'btn-outline' }}">
            {{ $category->name }}
        </a>
    @endforeach
</div>

@if($events->isEmpty())
    <div class="alert">
        <span>Nenhum evento encontrado nesta categoria.</span>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($events as $event)
            <div class="card bg-base-100 shadow-xl">
                <figure class="h-48 bg-base-300">
                    @if($event->bannerUrl())
                        <img src="{{ $event->bannerUrl() }}" alt="{{ $event->title }}" class="w-full h-full object-cover" />
                    @else
                        <div class="flex items-center justify-center w-full h-full text-base-content/40">Sem banner</div>
                    @endif
                </figure>
                <div class="card-body">
                    <div class="badge badge-secondary badge-sm">{{ $event->category->name }}</div>
                    <h2 class="card-title">{{ $event->title }}</h2>
                    <p class="text-sm text-base-content/70 line-clamp-2">{{ Str::limit($event->description, 100) }}</p>
                    <div class="text-sm space-y-1 mt-2">
                        <p>📅 {{ $event->date_time->format('d/m/Y H:i') }}</p>
                        <p>📍 {{ $event->location }}</p>
                        <p>👤 {{ $event->organizer->name }}</p>
                        <p>🎫 {{ $event->availableSpots() }} vagas disponíveis</p>
                    </div>
                    <div class="card-actions justify-end mt-4">
                        <a href="{{ route('events.show', $event) }}" class="btn btn-primary btn-sm">Ver Detalhes</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
