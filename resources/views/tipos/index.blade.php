@extends('layout')

@section('title', 'Tipos de Recetas')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>📂 Tipos de Recetas</h2>
    <a class="btn btn-success" href="{{ route('tipos.create') }}">+ Nuevo Tipo</a>
</div>

@if($tipos->isEmpty())
    <div class="alert alert-info">No hay tipos registrados.</div>
@else
    <div class="list-group shadow-sm">
        @foreach($tipos as $tipo)
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>{{ $tipo->nombre }}</div>
                <div class="btn-group" role="group" aria-label="Acciones tipo">
                    <a class="btn btn-warning btn-sm" href="{{ route('tipos.edit', $tipo->id) }}">Editar</a>
                    <form action="{{ route('tipos.destroy', $tipo->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo?')">Eliminar</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection
