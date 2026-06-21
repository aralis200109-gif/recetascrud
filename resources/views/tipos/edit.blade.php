@extends('layout')

@section('title', 'Editar Tipo')

@section('content')

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="card-title mb-4">✏️ Editar Tipo</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tipos.update', $tipo->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input id="nombre" type="text" name="nombre" value="{{ old('nombre', $tipo->nombre) }}" class="form-control @error('nombre') is-invalid @enderror" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Actualizar</button>
            <a href="{{ route('tipos.index') }}" class="btn btn-secondary ms-2">Volver</a>
        </form>
    </div>
</div>

@endsection
