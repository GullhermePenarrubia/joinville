@extends('layouts.app')

@section('title', 'Meus Eventos — Passaporte.io')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-bold">Painel do Organizador</h1>
        <p class="text-base-content/70">Gerencie seus eventos cadastrados.</p>
    </div>
    <a href="{{ route('admin.eventos.create') }}" class="btn btn-primary">Novo Evento</a>
</div>

@if($events->isEmpty())
    <div class="alert">
        <span>Você ainda não cadastrou nenhum evento.</span>
    </div>
@else
    <div class="overflow-x-auto bg-base-100 rounded-xl shadow">
        <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Categoria</th>
                    <th>Data</th>
                    <th>Vagas</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                    <tr>
                        <td class="font-medium">{{ $event->title }}</td>
                        <td><span class="badge badge-ghost">{{ $event->category->name }}</span></td>
                        <td>{{ $event->date_time->format('d/m/Y H:i') }}</td>
                        <td>{{ $event->availableSpots() }}/{{ $event->capacity }}</td>
                        <td class="flex gap-2">
                            <a href="{{ route('admin.eventos.edit', $event) }}" class="btn btn-ghost btn-xs">Editar</a>
                            <form action="{{ route('admin.eventos.destroy', $event) }}" method="POST"
                                  onsubmit="return confirm('Tem certeza que deseja excluir este evento?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-error btn-xs btn-outline">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>
@endif
@endsection
