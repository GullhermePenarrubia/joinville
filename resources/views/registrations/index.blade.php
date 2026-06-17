@extends('layouts.app')

@section('title', 'Minhas Inscrições — Passaporte.io')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold mb-2">Minhas Inscrições</h1>
    <p class="text-base-content/70">Histórico de eventos e códigos dos seus passaportes digitais.</p>
</div>

@if($registrations->isEmpty())
    <div class="alert">
        <span>Você ainda não se inscreveu em nenhum evento.</span>
    </div>
    <a href="{{ route('home') }}" class="btn btn-primary mt-4">Explorar Eventos</a>
@else
    <div class="overflow-x-auto bg-base-100 rounded-xl shadow">
        <table class="table">
            <thead>
                <tr>
                    <th>Evento</th>
                    <th>Categoria</th>
                    <th>Data</th>
                    <th>Código do Ingresso</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registrations as $event)
                    <tr>
                        <td class="font-medium">{{ $event->title }}</td>
                        <td><span class="badge badge-ghost">{{ $event->category->name }}</span></td>
                        <td>{{ $event->date_time->format('d/m/Y H:i') }}</td>
                        <td><code class="badge badge-primary font-mono">{{ $event->pivot->ticket_code }}</code></td>
                        <td>
                            <form action="{{ route('registrations.destroy', $event) }}" method="POST"
                                  onsubmit="return confirm('Deseja cancelar esta inscrição?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-error btn-xs btn-outline">Cancelar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $registrations->links() }}
    </div>
@endif
@endsection
