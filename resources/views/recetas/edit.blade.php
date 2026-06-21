@extends('layout')

@section('title', 'Editar Receta')

@section('content')

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="card-title mb-4">✏️ Editar Receta</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('recetas.update', $receta->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input id="nombre" type="text" name="nombre" value="{{ old('nombre', $receta->nombre) }}" class="form-control @error('nombre') is-invalid @enderror" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea id="descripcion" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="4" required>{{ old('descripcion', $receta->descripcion) }}</textarea>
                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tipo_id" class="form-label">Tipo</label>
                <select id="tipo_id" name="tipo_id" class="form-control @error('tipo_id') is-invalid @enderror" required>
                    <option value="">Seleccione</option>
                    @forelse($tipos as $tipo)
                        <option value="{{ $tipo->id }}" {{ old('tipo_id', $receta->tipo_id) == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                    @empty
                        <option value="" disabled>No hay tipos disponibles</option>
                    @endforelse
                </select>
                @error('tipo_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Actualizar</button>
            <a href="{{ route('recetas.index') }}" class="btn btn-secondary ms-2">Volver</a>
        </form>
    </div>
</div>

@endsection
