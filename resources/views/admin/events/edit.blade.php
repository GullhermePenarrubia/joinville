@extends('layouts.app')

@section('title', 'Editar Evento — Passaporte.io')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Editar Evento</h1>

    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <form action="{{ route('admin.eventos.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                @include('admin.events._form')
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="btn btn-primary">Atualizar Evento</button>
                    <a href="{{ route('admin.eventos.index') }}" class="btn btn-ghost">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
